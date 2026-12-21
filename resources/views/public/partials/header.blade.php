<div class="storefront-topbar"><div class="container-xl"><p>ارسال سفارش‌های ثبت‌شده در سریع‌ترین زمان ممکن</p><nav aria-label="لینک‌های سریع"><a href="{{ route('home') }}#articles">راهنمای خرید</a><a href="{{ route('home') }}#support">تماس با پشتیبانی</a></nav></div></div>
<header class="storefront-header"><div class="container-xl storefront-header__main">
    <div class="storefront-header__identity"><button class="storefront-icon-button storefront-menu-button" type="button" data-bs-toggle="offcanvas" data-bs-target="#storefront-menu" aria-controls="storefront-menu" aria-label="باز کردن منوی دسته‌بندی"><i class="ti ti-menu-2" aria-hidden="true"></i></button><a class="storefront-brand" href="{{ route('home') }}"><span class="storefront-brand__mark">ص ج</span><strong>فروشگاه صنعت جوان</strong></a></div>
    <form class="storefront-search" role="search" action="{{ route('products.index') }}" method="GET"><i class="ti ti-search" aria-hidden="true"></i><label class="visually-hidden" for="storefront-search">جست‌وجوی محصول، برند یا کد کالا</label><input id="storefront-search" name="search" type="search" value="{{ is_string(request('search')) ? request('search') : '' }}" maxlength="100" placeholder="جست‌وجوی محصول، برند یا کد کالا"></form>
    <div class="storefront-header__actions">
        <a class="storefront-category-button" href="{{ route('products.index') }}"><i class="ti ti-category-2" aria-hidden="true"></i>دسته‌بندی محصولات</a>
        @auth
            @if(auth()->user()->isStaff())
                <a class="storefront-icon-button storefront-action--desktop" href="{{ route('admin.dashboard') }}" aria-label="پنل مدیریت"><i class="ti ti-user"></i></a>
            @else
                <a class="storefront-icon-button storefront-action--desktop" href="{{ route('customer.orders.index') }}" aria-label="سفارش‌های من"><i class="ti ti-user"></i></a>
                <a class="storefront-icon-button storefront-action--desktop" href="{{ route('customer.profile.edit') }}" aria-label="ویرایش نمایه"><i class="ti ti-user-circle"></i></a>
                <a class="storefront-icon-button storefront-action--desktop" href="{{ route('customer.tickets.index') }}" aria-label="تیکت‌های من"><i class="ti ti-message-circle"></i></a>
                <a class="storefront-icon-button storefront-action--desktop" href="{{ route('customer.wallet.index') }}" aria-label="کیف پول من"><i class="ti ti-wallet"></i></a>
                <a class="storefront-icon-button storefront-action--desktop" href="{{ route('customer.notifications.index') }}" aria-label="اعلان‌های من"><i class="ti ti-bell"></i></a>
            @endif
        @else
            <a class="storefront-icon-button storefront-action--desktop" href="{{ route('customer.login') }}" aria-label="ورود مشتری"><i class="ti ti-user"></i></a>
        @endauth
        <a class="storefront-icon-button storefront-action--desktop" href="{{ route('home') }}#featured" aria-label="علاقه مندی ها"><i class="ti ti-heart"></i></a>
        <a class="storefront-icon-button storefront-cart" href="{{ route('cart.index') }}" aria-label="سبد خرید"><i class="ti ti-shopping-cart"></i><span>{{ $cartCount ?? 0 }}</span></a>
        <a class="storefront-support-button" href="{{ route('home') }}#support"><i class="ti ti-phone"></i>پشتیبانی ۰۲۱-۰۰۰۰ ۰۰۰۰</a>
    </div>
</div></header>
<x-ui.drawer id="storefront-menu" title="دسته بندی محصولات"><nav aria-label="منوی موبایل فروشگاه"><ul class="storefront-mobile-nav"><li><a href="{{ route('products.index') }}" data-bs-dismiss="offcanvas">همهٔ محصولات</a></li><li><a href="{{ route('cart.index') }}" data-bs-dismiss="offcanvas">سبد خرید</a></li><li><a href="{{ route('home') }}#categories" data-bs-dismiss="offcanvas">دسته بندی محصولات</a></li><li><a href="{{ route('home') }}#featured" data-bs-dismiss="offcanvas">محصولات منتخب</a></li><li><a href="{{ route('home') }}#brands" data-bs-dismiss="offcanvas">برندهای کاتالوگ</a></li><li><a href="{{ route('home') }}#articles" data-bs-dismiss="offcanvas">مطالب تخصصی</a></li>@auth @unless(auth()->user()->isStaff())<li><a href="{{ route('customer.orders.index') }}" data-bs-dismiss="offcanvas">سفارشهای من</a></li><li><a href="{{ route('customer.profile.edit') }}" data-bs-dismiss="offcanvas">ویرایش نمایه</a></li><li><a href="{{ route('customer.tickets.index') }}" data-bs-dismiss="offcanvas">تیکتهای من</a></li><li><a href="{{ route('customer.wallet.index') }}" data-bs-dismiss="offcanvas">کیف پول من</a></li><li><a href="{{ route('customer.notifications.index') }}" data-bs-dismiss="offcanvas">اعلانهای من</a></li>@endunless @endauth</ul></nav></x-ui.drawer>
