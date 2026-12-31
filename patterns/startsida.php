<?php 
/**
 * Title: Nordvik-IT - Startsida 
 * Slug: nordvik-it/startsida
 * Categories: featured
 * Post Types: page
 * 
 * @package Nordvik_IT 
 */
?>

<!-- wp:group {"tagName": "section", "className": "hero"} -->
 <section class = "wp-block-group hero">

    <!-- wp:group {"className": "container"} -->
        <div class = "wp-block-group container">

            <!-- wp:heading {"level":1} -->
             <h1 class = "wp-block-heading">Smarta IT-lösningar för en enklare vardag</h1>
             <!-- /wp:heading -->

             <!-- wp:paragraph -->
              <p>Vi hjälper privatpersoner och företag med datorservice, IT-support och stabila nätverkslösningar.</p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons -->
             <div class = "wp-block-buttons">
                <!-- wp:button -->
                 <div class = "wp-block-button">
                    <a class = "wp-block-button__link wp-element-button" href = "<?php echo esc_url( home_url( '/tjanster/') ); ?>">Upptäck våra tjänster</a>
                 </div>
                 <!-- /wp:button -->
             </div>
             <!-- /wp:buttons -->

        </div>
        <!-- /wp:group -->

 </section>
<!-- /wp:group -->


<!-- wp:group {"tagName": "section", "className": "services section-padding"} -->
 <section class = "wp-block-group services section-padding">
    <!-- wp:group {"className":"container"} -->
	<div class="wp-block-group container">

		<!-- wp:heading {"className":"section-title"} -->
		<h2 class="wp-block-heading section-title">Våra tjänster</h2>
		<!-- /wp:heading -->

		<!-- wp:group {"className":"services-grid"} -->
		<div class="wp-block-group services-grid">

			<!-- wp:group {"tagName":"article","className":"service-card"} -->
			<article class="wp-block-group service-card">

				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Datorservice</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>Vi felsöker, reparerar och uppgraderar datorer för att säkerställa optimal prestanda.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"service-link"} -->
				<p class="service-link"><a href="<?php echo esc_url( home_url( '/tjanster/#computer-service' ) ); ?>">Läs mer →</a></p>
				<!-- /wp:paragraph -->

			</article>
			<!-- /wp:group -->

			<!-- wp:group {"tagName":"article","className":"service-card"} -->
			<article class="wp-block-group service-card">

				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">IT-support</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>Personlig och effektiv teknisk support för både privatpersoner och företag.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"service-link"} -->
				<p class="service-link"><a href="<?php echo esc_url( home_url( '/tjanster/#it-support' ) ); ?>">Läs mer →</a></p>
				<!-- /wp:paragraph -->

			</article>
			<!-- /wp:group -->

			<!-- wp:group {"tagName":"article","className":"service-card"} -->
			<article class="wp-block-group service-card">

				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Nätverkslösningar</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>Installation, konfiguration och underhåll av säkra och stabila nätverk.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"service-link"} -->
				<p class="service-link"><a href="<?php echo esc_url( home_url( '/tjanster/#network' ) ); ?>">Läs mer →</a></p>
				<!-- /wp:paragraph -->

			</article>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</section>
<!-- /wp:group -->


<!-- wp:group {"tagName":"section","className":"about-preview section-padding"} -->
<section class="wp-block-group about-preview section-padding">

	<!-- wp:group {"className":"container about-grid"} -->
	<div class="wp-block-group container about-grid">

		<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
		<figure class="wp-block-image size-large">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/images/about.png' ); ?>" alt="IT-tekniker på Nordvik IT"/>
		</figure>
		<!-- /wp:image -->

		<!-- wp:group -->
		<div class="wp-block-group">

			<!-- wp:heading -->
			<h2 class="wp-block-heading">Din pålitliga IT-partner</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Nordvik IT är ett teknikföretag i Eskilstuna som erbjuder professionella IT-lösningar anpassade efter kundens behov.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p>Med teknisk kompetens, personligt bemötande och ett stort engagemang hjälper vi våra kunder att få en enklare digital vardag.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button">
					<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/om-oss/' ) ); ?>">Mer om oss</a>
				</div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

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
		<h2 class="wp-block-heading">Behöver du hjälp med IT?</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>Kontakta oss så hittar vi en lösning som passar dig.</p>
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

 