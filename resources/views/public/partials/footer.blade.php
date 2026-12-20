<footer class="storefront-footer" id="support">
    <div class="container-xl storefront-footer__grid">
        <section>
            <h2>فروشگاه صنعت جوان</h2>
            <p>تأمین قطعات، ابزار و تجهیزات صنعتی با مشخصات فنی شفاف و وضعیت موجودی مشخص؛ برای کارگاه‌ها، خطوط تولید و واحدهای تعمیر و نگهداری.</p>
            <div class="storefront-footer__trust-boxes" aria-label="نمادها و درگاه پرداخت">
                <div>نماد اعتماد</div>
                <div>درگاه پرداخت</div>
            </div>
        </section>
        <section>
            <h2>دسترسی سریع</h2>
            <ul>
                <li><a href="{{ route('products.index') }}">همهٔ محصولات</a></li>
                <li><a href="{{ route('home') }}#categories">دسته‌بندی محصولات</a></li>
                <li><a href="{{ route('home') }}#featured">محصولات منتخب</a></li>
                <li><a href="{{ route('home') }}#offers">پیشنهادهای ویژه</a></li>
                <li><a href="{{ route('home') }}#brands">برندهای کاتالوگ</a></li>
                <li><a href="{{ route('home') }}#articles">مطالب تخصصی</a></li>
            </ul>
        </section>
        <section>
            <h2>خدمات مشتریان</h2>
            <ul>
                <li><a href="#support">پیگیری سفارش</a></li>
                <li><a href="#support">شرایط ارسال</a></li>
                <li><a href="#support">رویهٔ بازگشت کالا</a></li>
                <li><a href="#support">سؤالات متداول</a></li>
                <li><a href="{{ route('home') }}#advice">درخواست مشاوره</a></li>
            </ul>
        </section>
        <section>
            <h2>تماس و ساعات پاسخ‌گویی</h2>
            <ul class="storefront-contact">
                <li><i class="ti ti-phone" aria-hidden="true"></i>۰۲۱-۰۰۰۰ ۰۰۰۰</li>
                <li><i class="ti ti-mail" aria-hidden="true"></i>info@example.com</li>
                <li><i class="ti ti-map-pin" aria-hidden="true"></i>نشانی فروشگاه (نمونهٔ دمو — با اطلاعات واقعی جایگزین شود)</li>
                <li><i class="ti ti-clock" aria-hidden="true"></i>شنبه تا چهارشنبه ۹ تا ۱۷ — پنجشنبه ۹ تا ۱۳</li>
                <li><i class="ti ti-shield-check" aria-hidden="true"></i>پاسخ‌گویی با شمارهٔ پیگیری</li>
            </ul>
            <div class="storefront-footer__socials">
                <a href="#support" aria-label="تلگرام"><i class="ti ti-brand-telegram" aria-hidden="true"></i></a>
                <a href="#support" aria-label="اینستاگرام"><i class="ti ti-brand-instagram" aria-hidden="true"></i></a>
            </div>
        </section>
    </div>
    <div class="container-xl storefront-footer__bottom">
        <p>© {{ now()->year }} فروشگاه صنعت جوان — تمام حقوق محفوظ است.</p>
        <nav aria-label="قوانین">
            <a href="#support">قوانین فروشگاه</a>
            <a href="#support">حریم خصوصی</a>
            <a href="#support">شرایط بازگشت کالا</a>
        </nav>
    </div>
</footer>
