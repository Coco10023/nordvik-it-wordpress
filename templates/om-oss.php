<?php
/**
 * Title: Nordvik IT - Om oss
 * Slug: nordvik-it/om-oss
 * Categories: featured
 * Post Types: page
 *
 * @package Nordvik_IT
 */
?>

<!-- wp:group {"tagName":"section","className":"section-padding"} -->
<section class="wp-block-group section-padding">

	<!-- wp:group {"className":"container about-grid"} -->
	<div class="wp-block-group container about-grid">

		<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
		<figure class="wp-block-image size-large">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/images/about.png' ); ?>" alt="Medarbetare på Nordvik IT"/>
		</figure>
		<!-- /wp:image -->

		<!-- wp:group -->
		<div class="wp-block-group">

			<!-- wp:heading -->
			<h2 class="wp-block-heading">Vilka är vi?</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Nordvik IT grundades 2020 i Eskilstuna med ambitionen att göra IT enklare och mer tillgängligt för privatpersoner och företag.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p>Vi erbjuder lösningar inom datorservice, IT-support och nätverksteknik. Vårt mål är att skapa långsiktiga kundrelationer genom kvalitet, trygghet och professionell service.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p>Vi tror på hållbara IT-lösningar där befintlig utrustning repareras och uppgraderas när det är möjligt.</p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</section>
<!-- /wp:group -->


<!-- wp:group {"tagName":"section","className":"team section-padding"} -->
<section class="wp-block-group team section-padding">

	<!-- wp:group {"className":"container"} -->
	<div class="wp-block-group container">

		<!-- wp:heading {"className":"section-title"} -->
		<h2 class="wp-block-heading section-title">Vårt team</h2>
		<!-- /wp:heading -->

		<!-- wp:group {"className":"team-grid"} -->
		<div class="wp-block-group team-grid">

			<!-- wp:group {"tagName":"article","className":"team-card"} -->
			<article class="wp-block-group team-card">

				<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
				<figure class="wp-block-image size-large">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/erik.png' ); ?>" alt="Porträtt av Erik Lindberg"/>
				</figure>
				<!-- /wp:image -->

				<!-- wp:group {"className":"team-info"} -->
				<div class="wp-block-group team-info">

					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">Erik Lindberg</h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"className":"team-role"} -->
					<p class="team-role">VD och IT-tekniker</p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph -->
					<p>Ansvarar för företagets verksamhet samt felsökning och reparation av datorer.</p>
					<!-- /wp:paragraph -->

				</div>
				<!-- /wp:group -->

			</article>
			<!-- /wp:group -->


			<!-- wp:group {"tagName":"article","className":"team-card"} -->
			<article class="wp-block-group team-card">

				<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
				<figure class="wp-block-image size-large">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/sara.png' ); ?>" alt="Porträtt av Sara Andersson"/>
				</figure>
				<!-- /wp:image -->

				<!-- wp:group {"className":"team-info"} -->
				<div class="wp-block-group team-info">

					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">Sara Andersson</h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"className":"team-role"} -->
					<p class="team-role">IT-supportspecialist</p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph -->
					<p>Hjälper våra kunder med teknisk support, programvara och digital säkerhet.</p>
					<!-- /wp:paragraph -->

				</div>
				<!-- /wp:group -->

			</article>
			<!-- /wp:group -->


			<!-- wp:group {"tagName":"article","className":"team-card"} -->
			<article class="wp-block-group team-card">

				<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
				<figure class="wp-block-image size-large">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/johan.png' ); ?>" alt="Porträtt av Johan Berg"/>
				</figure>
				<!-- /wp:image -->

				<!-- wp:group {"className":"team-info"} -->
				<div class="wp-block-group team-info">

					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">Johan Berg</h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"className":"team-role"} -->
					<p class="team-role">Nätverkstekniker</p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph -->
					<p>Arbetar med installation, konfiguration och underhåll av nätverksinfrastruktur.</p>
					<!-- /wp:paragraph -->

				</div>
				<!-- /wp:group -->

			</article>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</section>
<!-- /wp:group -->


<!-- wp:group {"tagName":"section","className":"contact-banner"} -->
<section class="wp-block-group contact-banner">

	<!-- wp:group {"className":"container"} -->
	<div class="wp-block-group container">

		<!-- wp:heading -->
		<h2 class="wp-block-heading">Vill du veta mer om oss?</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>Vi hjälper dig gärna med dina frågor.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button">
				<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>">Kontakta oss</a>
			</div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

	</div>
	<!-- /wp:group -->

</section>
<!-- /wp:group -->