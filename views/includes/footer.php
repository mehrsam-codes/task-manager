<style>
	.site-footer .footer-logo {
		height: 90px;
		width: auto;
		margin-block: -18px;
		/* فضای خالی دور لوگو را جبران می‌کند */
		display: block;
	}

	.site-footer .footer-link {
		color: var(--bs-secondary-color);
		text-decoration: none;
		transition: color .2s ease;
	}

	.site-footer .footer-link:hover,
	.site-footer .footer-link:focus-visible {
		color: var(--bs-danger);
	}

	.site-footer .footer-social {
		width: 36px;
		height: 36px;
		color: var(--bs-dark);
		transition: background-color .2s ease, color .2s ease, transform .2s ease;
	}

	.site-footer .footer-social:hover,
	.site-footer .footer-social:focus-visible {
		background-color: var(--bs-danger);
		border-color: var(--bs-danger) !important;
		color: #fff;
		transform: translateY(-2px);
	}

	@media (prefers-reduced-motion: reduce) {

		.site-footer .footer-link,
		.site-footer .footer-social {
			transition: none;
		}

		.site-footer .footer-social:hover {
			transform: none;
		}
	}
</style>

<footer class="site-footer bg-white border-top mt-5" dir="rtl">
	<div class="container">
		<div class="row g-4 justify-content-between pt-5 pb-4">

			<!-- برند -->
			<div class="col-12 col-lg-5">
				<a href="/" class="d-inline-block mb-3" aria-label="کاربان">
					<img class="footer-logo" src="../images/logo.jpeg" alt="کاربان">
				</a>
				<p class="text-secondary mb-3">
					کاربان ابزاری ساده و سریع برای مدیریت وظایف است؛ کارهایت را ثبت کن، مرتب کن و تا انجام نهایی پیگیری کن.
				</p>


			</div>

			<!-- لینک‌ها -->
			<div class="col-6 col-lg-2">
				<h2 class="h6 fw-bold mb-3">دسترسی سریع</h2>
				<ul class="list-unstyled small mb-0 d-grid gap-2">
					<li><a class="footer-link" href="/">خانه</a></li>
					<li><a class="footer-link" href="/pages/about.php">درباره ما</a></li>
					<li><a class="footer-link" href="/pages/pricing.php">پرداخت</a></li>
					<li><a class="footer-link" href="/pages/about.php#contact">تماس با ما</a></li>
				</ul>
			</div>

			<!-- اطلاعات تماس -->
			<div class="col-6 col-lg-3">
				<h2 class="h6 fw-bold mb-3">اطلاعات تماس</h2>
				<ul class="list-unstyled small text-secondary mb-0 d-grid gap-2">
					<li>تهران، خیابان نمونه، پلاک ۱۰</li>
					<li><a class="footer-link" href="tel:09961885896" dir="ltr">09961885896</a></li>
					<li><a class="footer-link" href="mehrsamdevelop@gmail.com" dir="ltr">mehrsamdevelop@gmail.com</a></li>
				</ul>
			</div>
		</div>

		<div class="border-top py-3 small text-secondary text-center text-lg-start">
			© <?= date('Y') ?> کاربان. تمامی حقوق محفوظ است.
		</div>
	</div>
</footer>