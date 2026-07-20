<?php
/**
 * Template Name: ALPHATEC AI Services
 * Description: AI Services division - build compliance intelligence, what we build, data-to-prediction flow.
 *
 * @package alphatec
 */
get_header();
?>

<!-- HERO -->
<header class="page-hero">
	<div class="wrap">
		<p class="eyebrow">ALPHATEC AI Services &middot; Data. Intelligence. Action.</p>
		<h1>Ready to Build<br>Intelligence?</h1>
		<p class="lead">Turn data into decisions. Partner with ALPHATEC to create AI-powered systems that improve efficiency, increase transparency and accelerate business performance, for manufacturers, organizations and regulated industries.</p>
		<div class="hero-cta">
			<?php
			alphatec_btn( 'Book an AI Strategy Session', home_url( '/ai-services/#strategy' ), 'primary' );
			?>
		</div>
	</div>
</header>

<!-- DATA -> ACTION -->
<section class="band">
	<div class="wrap">
		<div class="split">
			<div class="reveal">
				<p class="eyebrow">Data. Intelligence. Action.</p>
				<h2 style="margin-bottom:16px">Most organizations are surrounded by data but lack visibility.</h2>
				<p style="margin-bottom:14px">ALPHATEC combines AI, automation, compliance expertise and enterprise integration to turn information into measurable business value.</p>
				<p>From technical documentation and compliance records to engineering data and operational knowledge, we create AI-driven solutions that accelerate decisions and reduce manual effort.</p>
			</div>
			<div class="diagram reveal" aria-hidden="true">
				<!-- Data -> Knowledge -> Intelligence -> Automation -> Prediction -->
				<svg viewBox="0 0 300 380" role="img" aria-label="Data refined into knowledge, intelligence, automation and prediction">
					<path class="flow-line animated" d="M150 44 V70"/>
					<path class="flow-line animated" d="M150 110 V136"/>
					<path class="flow-line animated" d="M150 176 V202"/>
					<path class="flow-line animated" d="M150 242 V268"/>
					<rect x="70" y="14" width="160" height="30" rx="8" class="node-box"/><text x="150" y="34" text-anchor="middle" class="node-label dim">Data</text>
					<rect x="70" y="80" width="160" height="30" rx="8" class="node-box"/><text x="150" y="100" text-anchor="middle" class="node-label dim">Knowledge</text>
					<rect x="70" y="146" width="160" height="30" rx="8" class="node-box" stroke="var(--cyan)"/><text x="150" y="166" text-anchor="middle" class="node-label">Intelligence</text>
					<rect x="70" y="212" width="160" height="30" rx="8" class="node-box"/><text x="150" y="232" text-anchor="middle" class="node-label dim">Automation</text>
					<rect x="70" y="278" width="160" height="30" rx="8" class="node-box" stroke="var(--red)"/><text x="150" y="298" text-anchor="middle" class="node-label" style="fill:var(--red)">Prediction</text>
				</svg>
			</div>
		</div>
	</div>
</section>

<!-- AI BUILT AROUND YOUR BUSINESS -->
<section class="band">
	<div class="wrap">
		<div class="sec-head reveal">
			<p class="eyebrow">AI Built Around Your Business</p>
			<h2>Every organization has unique processes, systems and challenges.</h2>
			<p>We develop AI solutions tailored to your environment.</p>
		</div>
		<div class="grid-2 reveal">
			<div class="card"><h3>AI Agents</h3><p>Digital specialists that automate repetitive tasks, analyze information and support decision-making.</p></div>
			<div class="card"><h3>Knowledge Graphs</h3><p>Connect products, documents, regulations, standards and data into a single intelligence layer.</p></div>
			<div class="card"><h3>Intelligent Automation</h3><p>Reduce manual work through AI-powered workflows and process orchestration.</p></div>
			<div class="card"><h3>RAG Applications &amp; Chatbots</h3><p>Retrieval-augmented assistants and chatbots grounded in your own documents and data, delivering accurate, source-backed answers.</p></div>
		</div>
	</div>
</section>

<!-- WHAT WE BUILD -->
<section>
	<div class="wrap">
		<div class="sec-head reveal"><p class="eyebrow">What We Build</p><h2>Production-ready AI, not experiments.</h2></div>
		<div class="card-carousel reveal">
			<button type="button" class="car-arrow prev" data-dir="-1" aria-label="Previous card">&#10094;</button>
			<div class="card-track">
				<div class="card"><h3>AI-Powered Document Management</h3><p>Extract, classify and manage information automatically.</p></div>
				<div class="card"><h3>Predictive Analytics</h3><p>Identify risks, delays and opportunities before they impact operations.</p></div>
				<div class="card"><h3>AI Search &amp; Knowledge Assistants</h3><p>Enable employees to access critical information instantly.</p></div>
				<div class="card"><h3>Process Automation</h3><p>Automate complex workflows across departments and systems.</p></div>
				<div class="card accent-cyan"><h3>AI That Solves Real Business Problems.</h3><p>No experimentation. No isolated pilots. No disconnected tools. Production-ready AI that creates measurable operational impact.</p></div>
			</div>
			<button type="button" class="car-arrow next" data-dir="1" aria-label="Next card">&#10095;</button>
		</div>
	</div>
</section>

<!-- STRATEGY CTA -->
<section id="strategy" class="pricing-cta band">
	<div class="wrap">
		<div class="box reveal" style="background:var(--bg-2)">
			<p class="eyebrow center">Turn Data Into Decisions.</p>
			<h2 style="margin:8px auto 16px; max-width:24ch">Ready to Build Intelligence?</h2>
			<p style="max-width:56ch; margin:0 auto 28px">Partner with ALPHATEC to create AI-powered systems that improve efficiency, increase transparency and accelerate business performance.</p>
			<div class="hero-cta" style="justify-content:center">
				<?php alphatec_btn( 'Book a Session', '#session', 'primary' ); ?>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
