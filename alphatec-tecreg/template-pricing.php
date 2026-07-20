<?php
/**
 * Template Name: Pricing
 * Description: Pricing page structure with CTA — actual pricing intentionally left empty (to be provided later).
 *
 * @package alphatec
 */
get_header();
?>

<header class="page-hero">
	<div class="wrap">
		<p class="eyebrow">Pricing</p>
		<h1>Compliance intelligence,<br>priced for scale.</h1>
		<p class="lead">Flexible plans for manufacturers, organizations and regulated industries &mdash; from focused certification projects to group-wide TecReg deployment. Detailed pricing is coming soon.</p>
	</div>
</header>

<?php /* Pricing tiers hidden until final pricing is provided. ?>
<section style="padding-top:40px">
	<div class="wrap">
		<!--
			Pricing tiers are scaffolded but intentionally EMPTY per the brief.
			Fill in the price, cadence and feature lines when the content is provided.
		-->
		<div class="tiers reveal">
			<div class="tier">
				<span class="tname">Project</span>
				<div class="price">Price on request<small>per certification project</small></div>
				<ul>
					<li>Single certification project workspace</li>
					<li>Product List &amp; technical files</li>
					<li>Guided certification workflows</li>
					<li>Document management &amp; export</li>
				</ul>
				<?php alphatec_btn( 'Talk to Sales', '#demo', 'ghost' ); ?>
			</div>
			<div class="tier featured">
				<span class="tname">Platform</span>
				<div class="price">Price on request<small>per organization / year</small></div>
				<ul>
					<li>Everything in Project</li>
					<li>Predictive Management &amp; alerts</li>
					<li>Compliance AI agents</li>
					<li>Regulatory intelligence &amp; knowledge base</li>
					<li>Enterprise integrations (SAP, ERP, PLM, DMS)</li>
				</ul>
				<?php alphatec_btn( 'Request Demo', '#demo', 'primary' ); ?>
			</div>
			<div class="tier">
				<span class="tname">Group / TecReg OS</span>
				<div class="price">Custom<small>group-wide deployment</small></div>
				<ul>
					<li>Everything in Platform</li>
					<li>Multi-entity &amp; multi-market rollout</li>
					<li>ALPHATEC AI Services engagements</li>
					<li>Dedicated onboarding &amp; support</li>
				</ul>
				<?php alphatec_btn( 'Contact Us', 'mailto:thomas.krause@alpha-tec.gmbh', 'ghost' ); ?>
			</div>
		</div>

		<div class="review-note reveal" style="max-width:74ch; margin:40px auto 0; text-align:left">
			<b>Placeholder:</b> tier names and feature lines are a suggested structure only &mdash; final pricing and packaging to be provided by ALPHATEC. Remove or adjust before launch.
		</div>
	</div>
</section>
<?php */ ?>

<section class="pricing-cta band">
	<div class="wrap">
		<div class="box reveal" style="background:var(--bg-2)">
			<h2 style="margin:0 auto 16px; max-width:20ch">Contact sales</h2>
			<p style="max-width:52ch; margin:0 auto 28px">Our team will walk you through platform access and enterprise options.</p>
			<?php alphatec_btn( 'Talk to Sales', '#sales', 'primary' ); ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
