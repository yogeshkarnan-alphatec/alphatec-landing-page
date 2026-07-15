<?php
/**
 * Homepage — ALPHA Compliance Hub + ALPHATEC AI Services.
 *
 * @package alphatec
 */
get_header();
?>

<!-- ================= HERO ================= -->
<header class="hero" id="top">
	<canvas id="graph" aria-hidden="true"></canvas>
	<div class="wrap">
		<p class="eyebrow">Technical &amp; Regulatory Compliance &middot; TecReg OS</p>
		<h1>Compliance without <span class="accent">Complexity.</span></h1>
		<p class="lead">ALPHA Compliance Hub transforms technical and regulatory compliance into an AI-driven process &mdash; from engineering and product development to certification, approvals, market access and re-certification.</p>
		<div class="hero-cta">
			<?php
			alphatec_btn( 'Request Demo', '#demo', 'primary' );
			alphatec_btn( 'Explore Platform', home_url( '/alpha-compliance-hub/' ), 'ghost' );
			alphatec_btn( 'Talk to an ACH Expert', '#demo', 'ghost' );
			?>
		</div>
		<div class="hero-meta">
			<span>Regulatorily embedded data layer</span>
			<span>Mission-critical operating system</span>
			<span>Asset-light, AI-native</span>
		</div>
	</div>
</header>

<!-- ================= DUAL POSITIONING ================= -->
<section style="padding-top:40px">
	<div class="wrap">
		<div class="dual reveal">
			<div class="pillar">
				<span class="tag">ALPHA Compliance Hub</span>
				<h3>The AI Operating System for Technical &amp; Regulatory Compliance.</h3>
				<p>Connect engineering, regulatory intelligence, technical documentation, certification and market access into a single AI-powered platform. Reduce risk, accelerate certification and maintain compliance across the entire product lifecycle.</p>
				<div class="links">
					<a href="<?php echo esc_url( '#demo' ); ?>">Request Demo <span aria-hidden="true">&rarr;</span></a>
					<a href="<?php echo esc_url( home_url( '/alpha-compliance-hub/' ) ); ?>">Explore Platform <span aria-hidden="true">&rarr;</span></a>
					<a href="<?php echo esc_url( '#demo' ); ?>">Talk to an ACH Expert <span aria-hidden="true">&rarr;</span></a>
				</div>
			</div>
			<div class="pillar ai">
				<span class="tag">ALPHATEC AI Services</span>
				<h3>Building AI-powered data intelligence for regulated industries.</h3>
				<p>For manufacturers, organizations and regulated industries. Transform fragmented data into actionable intelligence &mdash; automate workflows, unlock knowledge, improve decision-making and scale operations through practical artificial intelligence.</p>
				<div class="links">
					<a href="<?php echo esc_url( home_url( '/ai-services/' ) ); ?>">Build Compliance Intelligence <span aria-hidden="true">&rarr;</span></a>
					<a href="<?php echo esc_url( home_url( '/ai-services/#strategy' ) ); ?>">Book an AI Strategy Session <span aria-hidden="true">&rarr;</span></a>
					<a href="<?php echo esc_url( home_url( '/ai-services/' ) ); ?>">Explore What's Possible <span aria-hidden="true">&rarr;</span></a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ================= PLATFORM MODULES ================= -->
<section id="platform">
	<div class="wrap">
		<div class="sec-head reveal">
			<p class="eyebrow">One Platform. Every Compliance Workflow.</p>
			<h2>Manage global technical and regulatory compliance from a single source of truth.</h2>
		</div>
		<div class="grid-3 reveal">
			<div class="card">
				<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 9v12"/></svg>
				<h3>Product List</h3>
				<p>Maintain a synchronized portfolio of products, technical files, approvals and compliance documentation.</p>
			</div>
			<div class="card">
				<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M9 12l2 2 4-4"/><path d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7z"/></svg>
				<h3>Certify</h3>
				<p>Drive certification projects faster with automated workflows, regulatory intelligence and document management.</p>
			</div>
			<div class="card">
				<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 14l3-4 3 3 4-6"/></svg>
				<h3>Predictive Management</h3>
				<p>Monitor deadlines, certificate validity, regulatory changes and compliance risks before they become business issues.</p>
			</div>
		</div>
	</div>
</section>

<div class="wrap"><hr class="divider"></div>

<!-- ================= AI AGENTS ================= -->
<section id="agents">
	<div class="wrap">
		<div class="agents-layout">
			<div class="reveal">
				<p class="eyebrow">Powered by Compliance AI</p>
				<h2 style="margin-bottom:16px">ACH transforms regulatory data into actionable intelligence.</h2>
				<p class="lead" style="margin-bottom:34px">A network of specialized AI agents works across your compliance surface &mdash; continuously monitoring, structuring and predicting.</p>
				<div class="agent-list">
					<div class="agent-row"><span class="k">01</span><div><h3 class="name">AI Regulatory Agent</h3><p>Continuously monitors standards, regulations and approval requirements.</p></div></div>
					<div class="agent-row"><span class="k">02</span><div><h3 class="name">AI Certification Agent</h3><p>Identifies certification pathways and required conformity assessments.</p></div></div>
					<div class="agent-row"><span class="k">03</span><div><h3 class="name">AI Documentation Agent</h3><p>Organizes, validates and structures technical documentation.</p></div></div>
					<div class="agent-row"><span class="k">04</span><div><h3 class="name">AI Audit Agent</h3><p>Prepares evidence and documentation for audits and inspections.</p></div></div>
					<div class="agent-row"><span class="k">05</span><div><h3 class="name">AI Risk Agent</h3><p>Predicts upcoming compliance gaps, expirations and approval risks.</p></div></div>
				</div>
			</div>
			<div class="diagram reveal" aria-hidden="true">
				<svg viewBox="0 0 400 400" role="img" aria-label="AI agents orbiting the ACH core">
					<defs>
						<radialGradient id="core" cx="50%" cy="50%" r="50%">
							<stop offset="0%" stop-color="var(--red-soft)"/>
							<stop offset="100%" stop-color="var(--red)"/>
						</radialGradient>
					</defs>
					<g class="flow-line animated">
						<line x1="200" y1="200" x2="200" y2="70"/>
						<line x1="200" y1="200" x2="323" y2="140"/>
						<line x1="200" y1="200" x2="323" y2="270"/>
						<line x1="200" y1="200" x2="200" y2="330"/>
						<line x1="200" y1="200" x2="77" y2="270"/>
						<line x1="200" y1="200" x2="77" y2="140"/>
					</g>
					<g>
						<circle cx="200" cy="70" r="26" class="node-box"/><text x="200" y="74" text-anchor="middle" class="node-label dim">REG</text>
						<circle cx="323" cy="140" r="26" class="node-box"/><text x="323" y="144" text-anchor="middle" class="node-label dim">CERT</text>
						<circle cx="323" cy="270" r="26" class="node-box"/><text x="323" y="274" text-anchor="middle" class="node-label dim">DOC</text>
						<circle cx="200" cy="330" r="26" class="node-box"/><text x="200" y="334" text-anchor="middle" class="node-label dim">AUDIT</text>
						<circle cx="77" cy="270" r="26" class="node-box"/><text x="77" y="274" text-anchor="middle" class="node-label dim">RISK</text>
						<circle cx="77" cy="140" r="26" class="node-box"/><text x="77" y="144" text-anchor="middle" class="node-label dim">ENG</text>
					</g>
					<circle cx="200" cy="200" r="46" fill="url(#core)"/>
					<circle cx="200" cy="200" r="46" fill="none" stroke="var(--red-soft)" stroke-width="1" opacity="0.5" class="node-pulse"/>
					<text x="200" y="196" text-anchor="middle" fill="#fff" font-family="var(--mono)" font-size="15" font-weight="700">ACH</text>
					<text x="200" y="212" text-anchor="middle" fill="rgba(255,255,255,.8)" font-family="var(--mono)" font-size="9" letter-spacing="1">AI CORE</text>
				</svg>
			</div>
		</div>
	</div>
</section>

<!-- ================= LIFECYCLE ================= -->
<section class="band">
	<div class="wrap">
		<div class="split">
			<div class="reveal">
				<p class="eyebrow">From Engineering to Market Readiness</p>
				<h2 style="margin-bottom:18px">Most compliance platforms start with certification.<br>ALPHA Compliance Hub starts much earlier.</h2>
				<p class="lead">ACH connects every stage of the product lifecycle through a unified compliance intelligence layer &mdash; so requirements are met by design, not discovered at the gate.</p>
				<div class="hero-cta"><?php alphatec_btn( 'See the platform', home_url( '/alpha-compliance-hub/' ), 'primary' ); ?></div>
			</div>
			<div class="flow reveal">
				<div class="flow-rail"><div class="pulse"></div></div>
				<div class="flow-step hot"><div class="flow-node"></div><div><div class="lbl">Product Planning</div><div class="sub">requirements by design</div></div></div>
				<div class="flow-step"><div class="flow-node"></div><div><div class="lbl">Engineering</div><div class="sub">standards mapped early</div></div></div>
				<div class="flow-step"><div class="flow-node"></div><div><div class="lbl">Design Reviews</div><div class="sub">conformity checks</div></div></div>
				<div class="flow-step"><div class="flow-node"></div><div><div class="lbl">Testing</div><div class="sub">evidence capture</div></div></div>
				<div class="flow-step hot"><div class="flow-node"></div><div><div class="lbl">Certification</div><div class="sub">automated workflows</div></div></div>
				<div class="flow-step"><div class="flow-node"></div><div><div class="lbl">Market Access</div><div class="sub">global approvals</div></div></div>
				<div class="flow-step hot"><div class="flow-node"></div><div><div class="lbl">Continuous Compliance &amp; Re-certification</div><div class="sub">predictive monitoring</div></div></div>
			</div>
		</div>
	</div>
</section>

<!-- ================= BENEFITS ================= -->
<section>
	<div class="wrap">
		<div class="sec-head reveal">
			<p class="eyebrow">Why Industry Leaders Choose ACH</p>
			<h2>Turn compliance from a resource-intensive function into a strategic digital capability.</h2>
		</div>
		<div class="benefits reveal">
			<div class="benefit"><div class="n">01</div><h3>Lower the Cost of Compliance</h3><p>Reduce certification expenses, engineering rework, approval delays and administrative overhead through AI-driven automation.</p></div>
			<div class="benefit"><div class="n">02</div><h3>Reduce Administrative Effort</h3><p>Automate repetitive compliance activities and document workflows.</p></div>
			<div class="benefit"><div class="n">03</div><h3>Accelerate Certification</h3><p>Shorten approval timelines through structured compliance management.</p></div>
			<div class="benefit"><div class="n">04</div><h3>Improve Regulatory Transparency</h3><p>Gain visibility into standards, approvals and obligations worldwide.</p></div>
			<div class="benefit"><div class="n">05</div><h3>Strengthen Risk Management</h3><p>Detect compliance issues before they impact operations.</p></div>
			<div class="benefit"><div class="n">06</div><h3>Enable Enterprise Integration</h3><p>Connect SAP, ERP, PLM, DMS and engineering systems.</p></div>
		</div>
	</div>
</section>

<!-- ================= STAT DASHBOARD ================= -->
<section style="padding-top:0">
	<div class="wrap">
		<div class="dash reveal">
			<div class="dash-bar"><span>Compliance Visible</span><span class="live">Live portfolio</span></div>
			<div class="stats">
				<div class="stat"><div class="v accent" data-count="97.8" data-suffix="%">0</div><div class="l">Portfolio Compliance</div></div>
				<div class="stat"><div class="v" data-count="24">0</div><div class="l">Certificates Expiring</div></div>
				<div class="stat"><div class="v" data-count="4">0</div><div class="l">Regulatory Changes</div></div>
				<div class="stat"><div class="v" data-count="1283">0</div><div class="l">Products Managed</div></div>
			</div>
		</div>
	</div>
</section>

<!-- ================= INTEGRATION DIAGRAM ================= -->
<section class="band">
	<div class="wrap">
		<div class="split">
			<div class="reveal">
				<p class="eyebrow">Enterprise Integration</p>
				<h2 style="margin-bottom:18px">SAP &rarr; AI &rarr; Compliance.</h2>
				<p class="lead">ACH sits between your systems of record and your regulatory obligations. Engineering, ERP and document data flow into an AI intelligence layer that returns insights, automation and decisions.</p>
				<div class="buildlist" style="margin-top:32px">
					<div class="item"><span>Continuous data accumulation from regulatory artefacts</span></div>
					<div class="item"><span>Proprietary technical &amp; regulatory decision engines</span></div>
					<div class="item"><span>Integration to ERP, PLM, DMS and engineering systems</span></div>
				</div>
			</div>
			<div class="diagram reveal" aria-hidden="true">
				<svg viewBox="0 0 400 300" role="img" aria-label="SAP, PLM and DMS flow through an AI intelligence layer into insights, automation and decisions">
					<!-- sources -->
					<rect x="20" y="20" width="100" height="40" rx="8" class="node-box"/><text x="70" y="45" text-anchor="middle" class="node-label">SAP</text>
					<rect x="150" y="20" width="100" height="40" rx="8" class="node-box"/><text x="200" y="45" text-anchor="middle" class="node-label">PLM</text>
					<rect x="280" y="20" width="100" height="40" rx="8" class="node-box"/><text x="330" y="45" text-anchor="middle" class="node-label">DMS</text>
					<!-- sources -> layer -->
					<path class="flow-line animated" d="M70 60 V90 H200"/>
					<path class="flow-line animated" d="M200 60 V116"/>
					<path class="flow-line animated" d="M330 60 V90 H200"/>
					<!-- AI layer -->
					<rect x="90" y="118" width="220" height="52" rx="10" fill="color-mix(in srgb, var(--red) 12%, var(--panel-2))" stroke="var(--red)" stroke-width="1.5"/>
					<circle cx="116" cy="144" r="6" fill="var(--red)" class="node-pulse"/>
					<text x="205" y="149" text-anchor="middle" class="node-label">AI Intelligence Layer</text>
					<!-- layer -> outputs -->
					<path class="flow-line animated" d="M200 170 V196"/>
					<path class="flow-line animated" d="M80 210 H320"/>
					<path class="flow-line animated" d="M80 196 V218"/>
					<path class="flow-line animated" d="M200 196 V218"/>
					<path class="flow-line animated" d="M320 196 V218"/>
					<!-- outputs: three evenly spaced -->
					<rect x="24" y="220" width="104" height="44" rx="8" class="node-box"/><text x="76" y="247" text-anchor="middle" class="node-label dim">Insights</text>
					<rect x="148" y="220" width="104" height="44" rx="8" class="node-box"/><text x="200" y="247" text-anchor="middle" class="node-label dim">Automation</text>
					<rect x="272" y="220" width="104" height="44" rx="8" class="node-box"/><text x="324" y="247" text-anchor="middle" class="node-label dim">Decisions</text>
				</svg>
			</div>
		</div>
	</div>
</section>

<!-- ================= AI SERVICES TEASER ================= -->
<section id="services">
	<div class="wrap">
		<div class="sec-head reveal">
			<p class="eyebrow">ALPHATEC AI Services &middot; Data. Intelligence. Action.</p>
			<h2>Ready to Build Intelligence?</h2>
			<p>Most organizations are surrounded by data but lack visibility. ALPHATEC combines AI, automation, compliance expertise and enterprise integration to turn information into measurable business value.</p>
		</div>
		<div class="grid-3 reveal">
			<div class="card"><h3>Compliance Intelligence Platforms</h3><p>Create a single source of truth for regulations, certifications and approvals.</p></div>
			<div class="card"><h3>AI-Powered Document Management</h3><p>Extract, classify and manage information automatically.</p></div>
			<div class="card"><h3>Predictive Analytics</h3><p>Identify risks, delays and opportunities before they impact operations.</p></div>
		</div>
		<div class="hero-cta reveal" style="margin-top:32px; justify-content:center">
			<?php alphatec_btn( 'Explore AI Services', home_url( '/ai-services/' ), 'primary' ); ?>
			<?php alphatec_btn( 'Book an AI Strategy Session', home_url( '/ai-services/#strategy' ), 'ghost' ); ?>
		</div>
	</div>
</section>

<!-- ================= INVESTOR TEASER ================= -->
<section id="investor" class="band">
	<div class="wrap">
		<div class="inv reveal">
			<div class="left">
				<p class="eyebrow">Investor Relations</p>
				<h2 style="font-size:1.9rem; margin-bottom:16px">Platform. Intelligence. Growth.</h2>
				<p>ALPHA Compliance Hub generates scalable recurring revenues through compliance automation. ALPHATEC AI Services expands customer value through high-impact AI solutions &mdash; together, an ecosystem where compliance data becomes a strategic asset.</p>
				<div class="hero-cta" style="margin-top:28px"><?php alphatec_btn( 'Investor Relations', home_url( '/investor-relations/' ), 'primary' ); ?></div>
			</div>
			<div class="right">
				<div class="lock">&#128274; Confidential</div>
				<h3 style="margin-bottom:10px">Investor Fact Sheet</h3>
				<p style="font-size:0.94rem; margin-bottom:22px">For investor discussion. Request password-protected access on the Investor Relations page.</p>
				<p style="font-size:0.86rem">Investor Relations Team<br><a href="mailto:investor.relations@alpha-tec.gmbh" style="color:var(--red)">investor.relations@alpha-tec.gmbh</a></p>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
