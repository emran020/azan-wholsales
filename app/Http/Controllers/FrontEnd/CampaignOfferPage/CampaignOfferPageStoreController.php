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

class CampaignOfferPageStoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:campaignoffer-create');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        try {
            DB::beginTransaction();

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

            // 1. Store Campaign Offer (no banner fields here anymore)
            $campaignOffer = CampaignOffer::create([
                'title'             => $request->title,
                'announcement'      => $request->announcement,
                'slug'              => $request->slug,
                'user_id'           => $userId,
                'web_id'            => $request->web_id,
                'start_date_time'   => $request->start_date,
                'end_date_time'     => $request->end_date,
                'special_offer_ids' => $specialOfferData,       // stored as JSON array
                'status'            => 1,
                'created_by'        => $userId,
            ]);

            // 2. Handle multiple web banner images
            if ($request->hasFile('banner_image')) {
                foreach ($request->file('banner_image') as $index => $image) {
                    $this->storeBanner($campaignOffer->id, 'web', $image, $index, $userId);
                }
            }

            // 3. Handle multiple app banner images
            if ($request->hasFile('app_banner_image')) {
                foreach ($request->file('app_banner_image') as $index => $image) {
                    $this->storeBanner($campaignOffer->id, 'app', $image, $index, $userId);
                }
            }

            // 4. Store Campaign Promos
            if ($request->title_promo) {
                foreach ($request->title_promo as $key => $title) {
                    $promo = CampaignPromo::create([
                        'campaign_offer_id' => $campaignOffer->id,
                        'user_id'           => $userId,
                        'title'             => $title,
                        'url'               => $request->url_promo[$key] ?? null,
                        // Legacy column stays empty — the image lives in the
                        // file manager now, and promo_image only survives as a
                        // fallback for rows not yet migrated to S3.
                        'promo_image'       => '',
                        'status'            => $request->status_promo[$key] ?? 1,
                        'created_by'        => $userId,
                    ]);

                    if ($request->hasFile("image_promo.$key")) {
                        $promo->replaceFiles('promo_image', $request->file("image_promo.$key"));
                    }
                }
            }

            // 5. Store Campaign Offer Products
            if ($request->offrer_product_title) {
                foreach ($request->offrer_product_title as $key => $title) {
                    $bgColor = $request->offrer_product_background_color[$key]
                        ?? $request->background_color[$key]
                        ?? null;

                    CampaignOfferProduct::create([
                        'campaign_offer_id'  => $campaignOffer->id,
                        'user_id'            => $userId,
                        'title'              => $title,
                        'button_text'        => $request->offrer_product_button_text[$key] ?? null,
                        'button_url'         => $request->offrer_product_button_url[$key] ?? null,
                        'background_color'   => $this->formatHexColor($bgColor),
                        'type'               => 'product',
                        'product_ids'        => !empty($request->product_id[$key])
                                                    ? explode(',', $request->product_id[$key])
                                                    : null,
                        'status'             => $request->status_product[$key] ?? 1,
                        'created_by'         => $userId,
                    ]);
                }
            }

            // 6. Store Campaign Special Offers (optional / non-mandatory)
            $specialOfferRowCount = max(
                count($request->input('special_offer_url', [])),
                count($request->input('special_offer_start_date', [])),
                count($request->input('special_offer_end_date', [])),
                count($request->file('special_offer_banner_image', [])),
                count($request->file('special_offer_mobile_banner_image', []))
            );

            for ($key = 0; $key < $specialOfferRowCount; $key++) {
                $url       = $request->special_offer_url[$key] ?? null;
                $startDate = !empty($request->special_offer_start_date[$key])
                    ? str_replace('T', ' ', $request->special_offer_start_date[$key])
                    : null;
                $endDate   = !empty($request->special_offer_end_date[$key])
                    ? str_replace('T', ' ', $request->special_offer_end_date[$key])
                    : null;
                $hasBanner       = $request->hasFile("special_offer_banner_image.$key");
                $hasMobileBanner = $request->hasFile("special_offer_mobile_banner_image.$key");

                if (empty($url) && empty($startDate) && empty($endDate) && !$hasBanner && !$hasMobileBanner) {
                    continue;
                }

                $campaignSpecialOffer = CampaignSpecialOffer::create([
                    'campaign_offer_id'   => $campaignOffer->id,
                    'user_id'             => $userId,
                    'banner_image'        => '',
                    'mobile_banner_image' => '',
                    'url'                 => $url,
                    'start_date_time'     => $startDate,
                    'end_date_time'       => $endDate,
                    'status'              => $request->status_special_offer[$key] ?? 1,
                    'created_by'          => $userId,
                ]);

                if ($hasBanner) {
                    $campaignSpecialOffer->replaceFiles('banner_image', $request->file("special_offer_banner_image.$key"));
                }

                if ($hasMobileBanner) {
                    $campaignSpecialOffer->replaceFiles('mobile_banner_image', $request->file("special_offer_mobile_banner_image.$key"));
                }
            }

            DB::commit();

            return redirect()->route('admin.campaignoffer.index')
                             ->with('success', 'Campaign Offer Created Successfully');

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
     * The form posts banner_image[] / app_banner_image[], which match neither
     * the model's `image_path` upload field nor a single record — one input
     * creates many rows. HasS3Upload's automatic request handling keys off the
     * field name, so it can't pick these up and each banner attaches its own
     * file explicitly.
     */
    private function storeBanner(int $campaignOfferId, string $type, $image, int $sortOrder, ?int $userId): void
    {
        $banner = CampaignOfferBanner::create([
            'campaign_offer_id' => $campaignOfferId,
            'type'              => $type,
            // Legacy column stays empty — see the promo note above.
            'image_path'        => '',
            'sort_order'        => $sortOrder,
            'status'            => 1,
            'created_by'        => $userId,
        ]);

        $banner->replaceFiles('image_path', $image);
    }
}
