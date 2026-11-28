<ul class="nav nav-tabs" style="margin-bottom: 18px;">
    <li class="{{ request()->routeIs('admin.daraz.settings') ? 'active' : '' }}">
        <a href="{{ route('admin.daraz.settings') }}"><i class="fa fa-cogs"></i> Settings &amp; Price %</a>
    </li>
    <li class="{{ request()->routeIs('admin.daraz.categories') ? 'active' : '' }}">
        <a href="{{ route('admin.daraz.categories') }}"><i class="fa fa-sitemap"></i> Category Mapping</a>
    </li>
    <li class="{{ request()->routeIs('admin.daraz.products') ? 'active' : '' }}">
        <a href="{{ route('admin.daraz.products') }}"><i class="fa fa-cubes"></i> Products Sync</a>
    </li>
    <li class="{{ request()->routeIs('admin.daraz.orders') ? 'active' : '' }}">
        <a href="{{ route('admin.daraz.orders') }}"><i class="fa fa-shopping-cart"></i> Daraz Orders</a>
    </li>
    <li class="{{ request()->routeIs('admin.daraz.logs') ? 'active' : '' }}">
        <a href="{{ route('admin.daraz.logs') }}"><i class="fa fa-list-alt"></i> Sync Logs</a>
    </li>
</ul>
