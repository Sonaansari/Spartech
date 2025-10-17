{{-- <div class="col-md-2 sidebar d-flex flex-column">
    <h5 class="text-center mb-4"><img src="{{ asset('public/admin/assets/img/spartech.png') }}" height="100%"
            width="200px"></h5>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link active" href="#"><i class="bi bi-house-door"></i> Dashboard</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-people"></i> Customer</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-briefcase"></i> Trader</a>
        </li>

        <!-- Product with dropdown -->
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#productMenu" role="button" aria-expanded="false"
                aria-controls="productMenu">
                <i class="bi bi-box-seam"></i> Product
                <i class="bi bi-chevron-down float-end"></i>
            </a>
            <ul class="collapse ps-4" id="productMenu">
                <li><a class="nav-link" href="#">Add Product</a></li>
                <li><a class="nav-link" href="#">Manage Products</a></li>
                <li><a class="nav-link" href="add-category">Category</a></li>
                <li><a class="nav-link" href="#">Attribute</a></li>
                <li><a class="nav-link" href="#">Bulk Import</a></li>
                <li><a class="nav-link" href="#">Product Review</a></li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-cart-check"></i> Order</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-credit-card"></i> Payments</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-tag"></i> Promotions</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-people-fill"></i> Our Staff</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-globe"></i> Website</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-graph-up"></i> Reports</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-chat-left-text"></i> Review</a>
        </li>
    </ul>
</div>

--}}


<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="active">
                    <a href="{{ route('admin.dashboard') }}"><img
                            src="{{ asset('admin/assets/img/icons/dashboard.svg') }}" alt="img" /><span>
                            Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.customers.index') }}">
                        <i data-feather="users"></i>
                        <span>Customers</span>
                    </a>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('admin/assets/img/icons/sales1.svg') }}" alt="img" />
                        <span>Traders</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('admin.traders.new') }}">Verify Traders</a></li>
                        <li><a href="{{ route('admin.traders.verified') }}">All Traders</a></li>
                    </ul>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ asset('admin/assets/img/icons/product.svg') }}"
                            alt="img" /><span>
                            Product</span>
                        <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('admin.products.create') }}">Add Product</a></li>
                        <li><a href="{{ route('admin.products.index') }}">Manage Product</a></li>

                        <li><a href="{{ route('admin.add-category') }}">Category</a></li>
                        <li><a href="{{ route('admin.attributes.index') }}">Attribute</a></li>
                        <li><a href="{{ route('admin.products.bulk-import.form') }}">Bulk Import</a></li>
                        <li><a href="#">Products Review</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ asset('admin/assets/img/icons/quotation1.svg') }}"
                            alt="img" /><span>
                            Orders</span>
                        <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">New Order</a></li>
                        <li><a href="#">Trader Order</a></li>
                        <li><a href="#">Customer Order</a></li>
                        <li><a href="{{ route('admin.quotes.index') }}">Request Quate</a></li>

                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ asset('admin/assets/img/icons/purchase1.svg') }}"
                            alt="img" /><span>
                            Payment</span>
                        <span class="menu-arrow"></span></a>
                    <ul>
                        <li>
                            <a href="{{ route('admin.upi-accounts.index') }}">Manage UPI / QR Accounts</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.bank-accounts.index') }}">Manage Bank Accounts</a>
                        </li>

                        <li><a href="#">Transaction</a></li>
                        <li><a href="#">Set Tax</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ asset('admin/assets/img/icons/expense1.svg') }}"
                            alt="img" /><span>
                            Promotions</span>
                        <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('admin.new-arrivals.index') }}">New Arrivals</a></li>
                        <li><a href="#">Offer</a></li>
                        <li><a href="#">Coupon Code</a></li>
                        <li><a href="#">Discount</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><i data-feather="layers"></i><span>
                            Our Staff</span>
                        <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Add User</a></li>
                        <li><a href="#">Role</a></li>
                    </ul>
                </li>


                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ asset('admin/assets/img/icons/time.svg') }}"
                            alt="img" /><span>
                            Report</span>
                        <span class="menu-arrow"></span></a>
                    <ul>
                        <li>
                            <a href="#">Purchase order report</a>
                        </li>
                        <li><a href="#">Inventory Report</a></li>
                        <li><a href="#">Sales Report</a></li>
                        <li><a href="#">Invoice Report</a></li>
                        <li><a href="#">Purchase Report</a></li>
                        <li><a href="#">Supplier Report</a></li>
                        <li><a href="#">Customer Report</a></li>
                    </ul>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ asset('admin/assets/img/icons/settings.svg') }}"
                            alt="img" /><span>
                            Website</span>
                    </a>

                </li>
                <li>
                    <a href="#"><i data-feather="file"></i><span> Review</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</div>