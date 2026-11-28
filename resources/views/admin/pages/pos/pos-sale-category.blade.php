@foreach ($categories as $category)
    <div class="category-parent" style="margin-bottom: 5px;">
        <button type="button" class="btn btn-primary btn-block cat-child" tabindex="-1"
            onclick="categoryToggle({{ $category->id }})" id="cat-btn-{{ $category->id }}"
            style="text-align: left; padding: 6px 10px; margin-bottom: 2px;">
            <i class="fa fa-folder" style="margin-right: 5px;"></i> {{ $category->name }}
            @if($category->subcategories->count())
                <i class="fa fa-chevron-down pull-right" id="cat-icon-{{ $category->id }}"></i>
            @endif
        </button>
        <div id="subcats-{{ $category->id }}" class="subcategory-list" style="display: none; padding-left: 20px;">
            <button type="button" class="btn btn-default btn-block cat-child" tabindex="-1"
                onclick="productByCategory({{ $category->id }})"
                style="text-align: left; padding: 4px 10px; font-size: 12px;">
                <i class="fa fa-tag" style="margin-right: 5px;"></i> All {{ $category->name }}
            </button>
            @foreach ($category->subcategories as $sub)
                <div class="subcategory-parent">
                    <button type="button" class="btn btn-default btn-block cat-child" tabindex="-1"
                        @if($sub->subcategories->count())
                            onclick="subCategoryToggle({{ $sub->id }})"
                        @else
                            onclick="productByCategory({{ $sub->id }})"
                        @endif
                        style="text-align: left; padding: 4px 10px; font-size: 12px;">
                        <i class="fa fa-tag" style="margin-right: 5px;"></i> {{ $sub->name }}
                        @if($sub->subcategories->count())
                            <i class="fa fa-chevron-down pull-right" id="subcat-icon-{{ $sub->id }}"></i>
                        @endif
                    </button>
                    @if($sub->subcategories->count())
                        <div id="subsubcats-{{ $sub->id }}" class="subsubcategory-list" style="display: none; padding-left: 20px;">
                            <button type="button" class="btn btn-default btn-block cat-child" tabindex="-1"
                                onclick="productByCategory({{ $sub->id }})"
                                style="text-align: left; padding: 3px 10px; font-size: 11px;">
                                <i class="fa fa-tag" style="margin-right: 5px;"></i> All {{ $sub->name }}
                            </button>
                            @foreach ($sub->subcategories as $subsub)
                                <button type="button" class="btn btn-default btn-block cat-child" tabindex="-1"
                                    onclick="productByCategory({{ $subsub->id }})"
                                    style="text-align: left; padding: 3px 10px; font-size: 11px;">
                                    <i class="fa fa-tag" style="margin-right: 5px;"></i> {{ $subsub->name }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endforeach
