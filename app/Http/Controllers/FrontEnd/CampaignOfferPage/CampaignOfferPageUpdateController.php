<?php

namespace App\Http\Controllers\FrontEnd\CampaignOfferPage;

use App\Http\Controllers\Controller;
use App\Models\Campaign\CampaignOffer;
use App\Models\Campaign\CampaignOfferBanner;
use App\Models\Campaign\CampaignOfferProduct;
use App\Models\Campaign\CampaignPromo;
use App\Models\Campaign\CampaignSpecialOffer;
use App\Models\SpecialOffer\SpecialOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CampaignOfferPageUpdateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:campaignoffer-edit');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $id)
    {
        $campaignOffer = CampaignOffer::with('campaignPromo', 'campaignOfferProduct', 'campaignSpecialOffers', 'banners')
                                      ->findOrFail($id);

        DB::beginTransaction();
        try {
            $userId = Auth::id();

            // Resolve slugs and titles for all selected special offer IDs
            $specialOfferIds   = $request->input('special_offer_ids', []);
            
            $specialOfferData = [];
            if (!empty($specialOfferIds)) {
                $specialOffers = SpecialOffer::whereIn('id', $specialOfferIds)->get(['id', 'slug', 'title']);
                foreach ($specialOffers as $offer) {
                    $specialOfferData[] = [
                        'id'    => $offer->id,
                        'slug'  => $offer->slug,
                        'title' => $offer->title,
                    ];
                }
            }

            // 1. Update Campaign Offer core fields (no banner columns)
            $campaignOffer->update([
                'title'             => $request->title,
                'slug'              => $request->slug,
                'announcement'      => $request->announcement,
                'web_id'            => $request->web_id,
                'special_offer_ids' => $specialOfferData,
                'start_date_time'   => $request->start_date
                                            ? str_replace('T', ' ', $request->start_date)
                                            : null,
                'end_date_time'     => $request->end_date
                                            ? str_replace('T', ' ', $request->end_date)
                                            : null,
                'updated_by'        => $userId,
            ]);

            // 2. Remove banners that the user marked for deletion
            $removeBannerIds = array_filter($request->input('remove_banner_ids', []));
            if (!empty($removeBannerIds)) {
                $bannersToDelete = CampaignOfferBanner::whereIn('id', $removeBannerIds)
                                                      ->where('campaign_offer_id', $campaignOffer->id)
                                                      ->get();
                foreach ($bannersToDelete as $banner) {
                    // getRawOriginal, not the accessor: a migrated banner reads
                    // back as a signed S3 URL, and only the legacy column value
                    // maps to a local path worth unlinking. The S3 object itself
                    // is removed by HasS3Upload's deleting hook.
                    $legacyPath = (string) $banner->getRawOriginal('image_path');
                    $storagePath = str_replace('/storage/', 'public/', $legacyPath);
                    if ($legacyPath !== '' && Storage::exists($storagePath)) {
                        Storage::delete($storagePath);
                    }
                    $banner->delete();
                }
            }

            // 3. Upload new web banners
            if ($request->hasFile('banner_image')) {
                $nextOrder = CampaignOfferBanner::where('campaign_offer_id', $campaignOffer->id)
                                                ->where('type', 'web')
                                                ->max('sort_order') ?? -1;
                foreach ($request->file('banner_image') as $image) {
                    $nextOrder++;
                    $this->storeBanner($campaignOffer->id, 'web', $image, $nextOrder, $userId);
                }
            }

            // 4. Upload new app banners
            if ($request->hasFile('app_banner_image')) {
                $nextOrder = CampaignOfferBanner::where('campaign_offer_id', $campaignOffer->id)
                                                ->where('type', 'app')
                                                ->max('sort_order') ?? -1;
                foreach ($request->file('app_banner_image') as $image) {
                    $nextOrder++;
                    $this->storeBanner($campaignOffer->id, 'app', $image, $nextOrder, $userId);
                }
            }

            // 5. Handle Promos
            $submittedPromoIds = array_filter($request->input('promo_id', []));

            $removedPromos = CampaignPromo::where('campaign_offer_id', $campaignOffer->id)
                ->when($submittedPromoIds, function ($q) use ($submittedPromoIds) {
                    $q->whereNotIn('id', $submittedPromoIds);
                });

            $removedPromos->update(['status' => 0, 'updated_by' => $userId]);
            $removedPromos->delete();

            if (!empty($request->title_promo)) {
                foreach ($request->title_promo as $key => $title) {
                    $promoId   = $request->promo_id[$key] ?? null;
                    $oldImage  = $request->existing_image_promo[$key] ?? null;
                    $imagePath = $oldImage ?? '';

                    $newImage = $request->hasFile("image_promo.$key")
                        ? $request->file("image_promo.$key")
                        : null;

                    if ($newImage && $oldImage) {
                        // The replacement lives on S3, so drop the legacy local
                        // file and stop carrying its path on the row.
                        $storagePath = str_replace('/storage/', 'public/', $oldImage);
                        if (Storage::exists($storagePath)) {
                            Storage::delete($storagePath);
                        }
                        $imagePath = '';
                    }

                    $promoData = [
                        'campaign_offer_id' => $campaignOffer->id,
                        'user_id'           => $userId,
                        'title'             => $title,
                        'url'               => $request->url_promo[$key] ?? null,
                        'promo_image'       => $imagePath,
                        'status'            => $request->status_promo[$key] ?? 1,
                        'updated_by'        => $userId,
                    ];

                    // Model instance rather than a query-builder update: the
                    // new image is attached through the file manager, which
                    // needs the record itself.
                    $promo = $promoId ? CampaignPromo::find($promoId) : null;

                    if ($promo) {
                        $promo->update($promoData);
                    } else {
                        $promoData['created_by'] = $userId;
                        $promo = CampaignPromo::create($promoData);
                    }

                    if ($newImage) {
                        $promo->replaceFiles('promo_image', $newImage);
                    }
                }
            }

            // 6. Handle Campaign Offer Products
            $submittedSectionIds = array_filter($request->input('section_id', []));

            $removedSections = CampaignOfferProduct::where('campaign_offer_id', $campaignOffer->id)
                ->when($submittedSectionIds, function ($q) use ($submittedSectionIds) {
                    $q->whereNotIn('id', $submittedSectionIds);
                });

            $removedSections->update(['status' => 0, 'updated_by' => $userId]);
            $removedSections->delete();

            if (!empty($request->offrer_product_title)) {
                foreach ($request->offrer_product_title as $key => $title) {
                    $sectionId   = $request->section_id[$key] ?? null;
                    $bgColor     = $request->offrer_product_background_color[$key]
                        ?? $request->background_color[$key]
                        ?? null;

                    $productData = [
                        'campaign_offer_id' => $campaignOffer->id,
                        'user_id'           => $userId,
                        'title'             => $title,
                        'button_text'       => $request->offrer_product_button_text[$key] ?? null,
                        'button_url'        => $request->offrer_product_button_url[$key] ?? null,
                        'background_color'  => $this->formatHexColor($bgColor),
                        'type'              => 'product',
                        'product_ids'       => !empty($request->product_id[$key])
                                                  ? explode(',', $request->product_id[$key])
                                                  : null,
                        'status'            => $request->status_offrer_product[$key] ?? 1,
                        'updated_by'        => $userId,
                    ];

                    if ($sectionId) {
                        CampaignOfferProduct::where('id', $sectionId)->update($productData);
                    } else {
                        $productData['created_by'] = $userId;
                        CampaignOfferProduct::create($productData);
                    }
                }
            }

            // 7. Handle Campaign Special Offers (optional / non-mandatory)
            $submittedSpecialOfferIds = array_filter($request->input('campaign_special_offer_id', []));

            $removedSpecialOffersQuery = CampaignSpecialOffer::where('campaign_offer_id', $campaignOffer->id);
            if (!empty($submittedSpecialOfferIds)) {
                $removedSpecialOffersQuery->whereNotIn('id', $submittedSpecialOfferIds);
            }
            $removedSpecialOffers = $removedSpecialOffersQuery->get();
            foreach ($removedSpecialOffers as $removedSpecialOffer) {
                $removedSpecialOffer->update(['status' => 0, 'updated_by' => $userId]);
                $removedSpecialOffer->delete();
            }

            $specialOfferRowCount = max(
                count($request->input('campaign_special_offer_id', [])),
                count($request->input('special_offer_url', [])),
                count($request->input('special_offer_start_date', [])),
                count($request->input('special_offer_end_date', [])),
                count($request->file('special_offer_banner_image', [])),
                count($request->file('special_offer_mobile_banner_image', []))
            );

            for ($key = 0; $key < $specialOfferRowCount; $key++) {
                $specialOfferId  = $request->campaign_special_offer_id[$key] ?? null;
                $oldBanner       = $request->existing_special_offer_banner_image[$key] ?? null;
                $oldMobileBanner = $request->existing_special_offer_mobile_banner_image[$key] ?? null;
                $bannerPath      = $oldBanner ?? '';
                $mobileBannerPath = $oldMobileBanner ?? '';

                $newBanner = $request->hasFile("special_offer_banner_image.$key")
                    ? $request->file("special_offer_banner_image.$key")
                    : null;
                $newMobileBanner = $request->hasFile("special_offer_mobile_banner_image.$key")
                    ? $request->file("special_offer_mobile_banner_image.$key")
                    : null;

                $url       = $request->special_offer_url[$key] ?? null;
                $startDate = !empty($request->special_offer_start_date[$key])
                    ? str_replace('T', ' ', $request->special_offer_start_date[$key])
                    : null;
                $endDate   = !empty($request->special_offer_end_date[$key])
                    ? str_replace('T', ' ', $request->special_offer_end_date[$key])
                    : null;

                // Skip completely empty rows
                if (
                    empty($specialOfferId)
                    && empty($url)
                    && empty($startDate)
                    && empty($endDate)
                    && !$newBanner
                    && !$newMobileBanner
                    && empty($oldBanner)
                    && empty($oldMobileBanner)
                ) {
                    continue;
                }

                if ($newBanner && $oldBanner) {
                    $storagePath = str_replace('/storage/', 'public/', $oldBanner);
                    if (Storage::exists($storagePath)) {
                        Storage::delete($storagePath);
                    }
                    $bannerPath = '';
                }

                if ($newMobileBanner && $oldMobileBanner) {
                    $storagePath = str_replace('/storage/', 'public/', $oldMobileBanner);
                    if (Storage::exists($storagePath)) {
                        Storage::delete($storagePath);
                    }
                    $mobileBannerPath = '';
                }

                $specialOfferDataRow = [
                    'campaign_offer_id'   => $campaignOffer->id,
                    'user_id'             => $userId,
                    'banner_image'        => $bannerPath,
                    'mobile_banner_image' => $mobileBannerPath,
                    'url'                 => $url,
                    'start_date_time'     => $startDate,
                    'end_date_time'       => $endDate,
                    'status'              => $request->status_special_offer[$key] ?? 1,
                    'updated_by'          => $userId,
                ];

                $campaignSpecialOffer = $specialOfferId ? CampaignSpecialOffer::find($specialOfferId) : null;

                if ($campaignSpecialOffer) {
                    $campaignSpecialOffer->update($specialOfferDataRow);
                } else {
                    $specialOfferDataRow['created_by'] = $userId;
                    $campaignSpecialOffer = CampaignSpecialOffer::create($specialOfferDataRow);
                }

                if ($newBanner) {
                    $campaignSpecialOffer->replaceFiles('banner_image', $newBanner);
                }

                if ($newMobileBanner) {
                    $campaignSpecialOffer->replaceFiles('mobile_banner_image', $newMobileBanner);
                }
            }

            DB::commit();
            return redirect()->route('admin.campaignoffer.index')
                             ->with('success', 'Campaign Offer Updated Successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Normalize color input to Hex format (#RRGGBB or #RRGGBBAA).
     */
    private function formatHexColor(?string $color): ?string
    {
        if ($color === null) {
            return null;
        }

        $color = trim($color);
        if ($color === '') {
            return null;
        }

        // Handle rgba(r, g, b, a) or rgb(r, g, b)
        if (preg_match('/^rgba?\s*\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})/i', $color, $matches)) {
            $r = min(255, max(0, (int) $matches[1]));
            $g = min(255, max(0, (int) $matches[2]));
            $b = min(255, max(0, (int) $matches[3]));
            return sprintf('#%02x%02x%02x', $r, $g, $b);
        }

        // Handle raw hex string
        $raw = ltrim($color, '#');
        // 8-digit hex (#rrggbbaa) -> take 6 digits
        if (preg_match('/^[a-f0-9]{8}$/i', $raw)) {
            return '#' . strtolower(substr($raw, 0, 6));
        }
        // 6-digit hex (#rrggbb)
        if (preg_match('/^[a-f0-9]{6}$/i', $raw)) {
            return '#' . strtolower($raw);
        }
        // 3-digit hex (#rgb)
        if (preg_match('/^[a-f0-9]{3}$/i', $raw)) {
            $expanded = $raw[0].$raw[0].$raw[1].$raw[1].$raw[2].$raw[2];
            return '#' . strtolower($expanded);
        }

        if (!str_starts_with($color, '#')) {
            $color = '#' . $color;
        }

        return strtolower($color);
    }

    /**
     * banner_image[] / app_banner_image[] match neither the model's
     * `image_path` upload field nor a single record, so HasS3Upload's
     * automatic request handling can't pick them up — each banner attaches
     * its own file explicitly.
     */
    private function storeBanner(int $campaignOfferId, string $type, $image, int $sortOrder, ?int $userId): void
    {
        $banner = CampaignOfferBanner::create([
            'campaign_offer_id' => $campaignOfferId,
            'type'              => $type,
            // Legacy column stays empty — image_path only survives as a
            // fallback for rows not yet migrated to S3.
            'image_path'        => '',
            'sort_order'        => $sortOrder,
            'status'            => 1,
            'created_by'        => $userId,
        ]);

        $banner->replaceFiles('image_path', $image);
    }
}
