<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        @php
        //remeber the slug is
        //put here('user',Auth::user()->role_id)) from permission table,so the user,role,category,sub-category,Product
        //and setting
        //are delivered from permissions table under slug column
        $PermissionUser=App\Models\Permission_role::getPermission('user',Auth::user()->role_id);
        $PermissionRole=App\Models\Permission_role::getPermission('role',Auth::user()->role_id);
        $PermissionCategory=App\Models\Permission_role::getPermission('category',Auth::user()->role_id);
        $PermissionSubCategory=App\Models\Permission_role::getPermission('sub-category',Auth::user()->role_id);
        $PermissionProduct=App\Models\Permission_role::getPermission('product',Auth::user()->role_id);
        $PermissionSetting=App\Models\Permission_role::getPermission('setting',Auth::user()->role_id);
        @endphp
        <li class="nav-item">
            <a class="nav-link @if(Request::segment(2) != 'dashboard') collapsed @endif "
                href="{{ url('panel/dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>
        @if(!empty($PermissionUser))
        <li class="nav-item">
            <a class="nav-link @if(Request::segment(2) != 'user') collapsed @endif" href="{{ url('panel/user') }}">
                <i class="bi bi-person"></i>
                <span>User</span>
            </a>
        </li>
        @endif

        @if(!empty($PermissionRole))
        <li class="nav-item">
            <a class="nav-link @if(Request::segment(2) != 'role') collapsed @endif" href="{{ url('/panel/role') }}">
                <i class="bi bi-person"></i>
                <span>Role</span>
            </a>
        </li>
        @endif

        @if(!empty($PermissionCategory))
        <li class="nav-item">
            <a class="nav-link @if(Request::segment(2) != 'category') collapsed @endif"
                href="{{ url('/panel/category') }}">
                <i class="bi bi-person"></i>
                <span>Category</span>
            </a>
        </li>
        @endif

        @if(!empty($PermissionSubCategory))
        <li class="nav-item">
            <a class="nav-link @if(Request::segment(2) != 'subCategory') collapsed @endif"
                href="{{ url('/panel/subCategory') }}">
                <i class="bi bi-person"></i>
                <span>Sub Category</span>
            </a>
        </li>
        @endif

        @if(!empty($PermissionProduct))
        <li class="nav-item">
            <a class="nav-link @if(Request::segment(2) != 'product') collapsed @endif"
                href="{{ url('/panel/product') }}">
                <i class="bi bi-person"></i>
                <span>Product</span>
            </a>
        </li>
        @endif
        @if(!empty($PermissionSetting))
        <li class="nav-item">
            <a class="nav-link @if(Request::segment(2) != 'setting') collapsed @endif"
                href="{{ url('/panel/setting') }}">
                <i class="bi bi-person"></i>
                <span>Setting</span>
            </a>
        </li>
        @endif
    </ul>
</aside>