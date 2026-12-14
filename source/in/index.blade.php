@extends('_layouts.page')

@section('social')
<meta property="og:title" content="DevConf.IN">
<meta property="og:site_name" content="DevConf.IN">
<meta property="og:description" content="DevConf are free and open, annual, open-source community conferences for community contibutors, sponsored by Red Hat.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://devconf.info">
<meta property="og:image" content="https://devconf.info/assets/images/devconf-in-social.png">
<meta property="twitter:image" content="https://devconf.info/assets/images/devconf-in-social.png">
@endsection

@section('css')
<link rel="stylesheet" href="{{ mix('css/site.css', 'assets/build') }}">
<link rel="stylesheet" href="{{ mix('css/timeline.css', 'assets/build') }}">
@endsection

@section('title')
<title>DevConf.IN 2027</title>
@endsection


@section('body')
<header class="masthead min-vh-100">
	<nav class="mb-1 navbar navbar-expand-lg navbar-dark fixed-top">
		<span class="nav-brand"><a href="#" class="home"><img src="/assets/images/devconf-logo-in-reverse.svg" alt="DevConf logo"></a></span>
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarMobile"
		    aria-controls="navbarMobile" aria-expanded="false" aria-label="Toggle navigation">
		    <span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarMobile">
			<ul class="navbar-nav ml-auto pr-5">
				<li class="nav-item active px-3">
					<a href="#about" class="nav-link local">About</a>
				</li>
				<!--<li class="nav-item active px-3">
                    <a href="#registration" class="nav-link local">Registration</a>
                </li>-->
                <li class="nav-item active px-3">
                    <a href="#topics" class="nav-link local">Topics</a>
                </li>
                <li class="nav-item active px-3">
					<a href="#partners" class="nav-link local">Partners</a>
				</li>
				<li class="nav-item active px-3">
					<a href="#news" class="nav-link local">News</a>
				</li>
			    <li class="nav-item active px-3">
					<a href="/in/faq" class="nav-link local">FAQ</a>
				</li>
				<!--<li class="nav-item active px-3">
					<a href="#hotels" class="nav-link local">Hotels</a>
				</li>
    			<li class="nav-item active px-3">
					<a href="/in/schedule" class="nav-link local">Schedule</a>
				</li>-->
				<li class="nav-item active px-3">
					<a href="/coc" class="nav-link local" target="_blank">Policies</a>
				</li>
			</ul>
		</div>
	</nav>
	<div class="row mr-0 mt-5" style="height: 85%">
		<div class="col-lg-1 border-right text-center pr-0">
			<a href="mailto:info@devconf.in" target="_blank" title="Mail"><img src="/assets/images/mail.svg" alt="mail" class="social-icon"></a>
            <a href="https://www.instagram.com/devconfindia/" target="_blank" title="Instagram"><img src="/assets/images/instagram.svg" alt="instagram" class="social-icon"></a>
			<a href="https://www.linkedin.com/company/devconf-in/" target="_blank" title="LinkedIn"><img src="/assets/images/linkedin.svg" alt="linkedin" class="social-icon"></a>
			<a href="https://matrix.to/#/#2026.in:devconf.cz" target="_blank" title=""><img src="/assets/images/matrix.svg" alt="matrix" class="social-icon"></a>
			<a href="https://www.youtube.com/channel/UCmYAQDZIQGm_kPvemBc_qwg" target="_blank" title="YouTube"><img src="/assets/images/youtube.svg" alt="youtube" class="social-icon"></a>
			<a href="https://github.com/devconfcz/devconf" target="_blank" title="Git Hub"><img src="/assets/images/github.svg" alt="github" class="social-icon"></a>
		</div>
		<div class="col-lg-10 h-100 px-0">
                	<div style="padding: 5% 0 0 0">
                        	<img src="/assets/images/devconf-logo-in-reverse.svg" alt="DevConf logo" class="text-logo">
                        	<img src="/assets/images/devconf-abstract.svg" alt="DevConf abstract logo" class="abstract-logo">
                        </div>
			<div class="heading-text mont-400 h5 pb-5">
				open source community conference
			</div>
			<div class="heading-text mont-700 h1 pt-3">
				February 26 - 27, 2027
			</div>
			<div class="heading-text mont-700 h4">
				<i class="fa fa-map-marker"></i> MIT World Peace University (MIT WPU), Pune
			</div>
			<!--<div class="heading-text pt-5 mt-2">
                <a href="https://pretalx.devconf.info/devconf-in-2027/cfp" target="_blank" class="nav-link local border p-3 h2 mont-700" style="border-width: 3px !important;">CALL FOR PROPOSALS</a>
            </div>
            <div class="heading-text mt-2">
                <a href="https://photos.app.goo.gl/me2XZqLYQ3LGKgTDA" target="_blank" class="nav-link local border p-3 h2 mont-700" style="border-width: 3px !important;">2025 PHOTOS</a>
            </div>-->
            <div class="heading-text mont-400 h5 pb-2 pb-lg-2">
                 Registrations opens soon.
            </div>
           
		</div>
	</div>
</header>

<section id="about" class="mx-auto col-lg-11">
	<div class="row mt-4 py-5">
		<div class="col-lg-4 mx-5 mb-5 text-center">
			<img src="/assets/images/devconf-d-pune.png" class="mw-100" alt="DevConf image asset">
		</div>
		<div class="col-lg-6 px-5">
			<h1 class="mont-700 underline pb-4">About DevConf</h1>
			<div class="os-400">
                <p>DevConf.IN is the annual developer's conference organized by Red Hat. The conference provides a platform to the FOSS community participants and 
		enthusiasts to come together and engage in knowledge sharing activities through technical talks, workshops, panel discussions, hackathons and much more.</p>
		
		<p>There is no admission or ticket charge for DevConf events. However, you are required to complete a free registration.
		Talks, presentations and workshops will all be in English. More information coming soon!</p>

                <p>We are committed to fostering an open and welcoming environment at our conference.
                   We set expectations for inclusive behavior through our code of conduct and media policies, and are prepared to enforce these.</p>
			</div>
		</div>
	</div>
</section>
<!--<section id="registration" class="mx-auto col-lg-11">
    <div class="mt-4 py-5">
    	<h1 class="mont-700 underline pb-4">Registration</h1>
        <div class="os-400">
            Regular tickets are sold out. If a spot opens up while you are on the waitlist, you’ll have 24 hours to redeem your invite via email.<br><br>

A valid ticket is required for entry. If you don't have one, please note that we may release at-the-door tickets on the day of the event depending on venue capacity. We will announce availability on social media. Please do not arrive before 10:30 AM to allow us time to assess attendance.
        </div>
        <link rel="stylesheet" type="text/css" href="https://pretix.eu/devconf/devconfin2026/widget/v2.css">
        <script type="text/javascript" src="https://pretix.eu/widget/v2.en.js" async></script>

        <div class="pretix-widget-compat" event="https://pretix.eu/devconf/devconfin2026/" single-item-select="button"></div>
        <noscript>
           <div class="pretix-widget">
               <div class="pretix-widget-info-message">
                    JavaScript is disabled in your browser. To access our ticket shop without JavaScript, please <a target="_blank" rel="noopener" href="https://pretix.eu/devconf/devconfin2026/">click here</a>.
                </div>
           </div>
        </noscript> 
    </div>
</section>-->
<section id="topics" class="mx-auto col-lg-11">	
	<div class="row">
		<div class="h1 mx-5 mont-700">Topics</div>
	</div>
	<div class="row py-4">
		<div class="col-xs-10 col-xs-offset-1 col-sm-10 col-sm-offset-2 mx-auto">
			<ul class="timeline timeline-centered">
			<?php

				$topics = array(
						array("name"=>"Enterprise AI and MLOps","description"=>"Advancements in open-weight AI models, agentic workflows, model serving, and enterprise MLOps platforms shaping the future of artificial intelligence, machine learning, and data science.<br><i>AI/ML, Data Science, MLOps, LLM Inference, vLLM, Generative AI, OpenShift AI, RHEL AI, Kubeflow, Neural Networks, Agentic Workflows, Model Lifecycle Management, Feature Stores, llm-d, MLFlow, PyTorch, Kubernetes</i>"),
						array("name"=>"Software Supply Chain Security & Agentic AppSec","description"=>"Best practices and technologies for securing software pipelines, agentic vulnerability remediation, dependency management at AI speed, encryption, xBOMs, non-human identities, and zero-trust architectures.<br><i>Software Supply Chain Security, Vulnerability Management, Lightwell, SBOM, Zero Trust, Cloud Security, Encryption, Privacy, Compliance, Threat Modeling, DevSecOps Pipelines</i>"),
						array("name"=>"Data Sovereignty and Sovereign AI","description"=>"Technologies and frameworks focused on localized data residency, privacy compliance, data governance, and secure local execution of AI models and enterprise workloads.<br><i>Data Sovereignty, Sovereign AI, Sovereign Cloud, Confidential Computing, Data Residency, Data Governance, Privacy, Compliance, Local Model Deployment, Data Security</i>"),
						array("name"=>"Engineering Operations & IT Automation", "description"=>"Intelligent, AI-driven IT operations, systems management, and automation across the ecosystem, integrating SRE, IT operations, observability, monitoring, and security across distributed environments.<br><i>Engineering Operations, IT Operations, AIOps, Ansible, Automation, SRE, DevOps, DevSecOps, Testing and Quality Assurance, Observability, Telemetry, Tracing, IT Infrastructure Monitoring, Incident Automation, Infrastructure as Code (IaC), Configuration Management</i>"),
						array("name"=>"Modern Infrastructure, Edge & Virtualization","description"=>"Building, operating, and scaling hybrid cloud systems across container orchestration, edge fleet management, infrastructure modernization, and virtualization migration strategies.<br><i>Containers, Kubernetes, Edge Computing, Hybrid Cloud Systems, OpenShift, OpenShift Virtualization, KubeVirt, Infrastructure Modernization, Sustainable Computing, Green IT, Virtualization Migration, Microservices, Image-based Operating Systems, New Linux distribution techniques</i>"),
						array("name"=>"Platform Engineering and Developer Experience","description"=>"Innovations in building internal developer platforms, modern CI/CD, developer tooling, and user experience (UX) engineering to streamline product development and developer workflows.<br><i>Platform Engineering, Developer Experience (DevEx), Developer Tooling, Internal Developer Platforms (IDP), UX/UI Design, Design Thinking, Prototyping, Accessibility</i>"),
						array("name"=>"Open Track","description"=>"A flexible track for community members to introduce diverse subjects driving open-source innovation, low-level systems engineering, upstream collaboration, and unique technological advancements.<br><i>Open Source, Open Hardware, Linux, Systems Programming, Programming Languages, Rust, Upstream Governance, FOSS, Collaborative Development, Community Building, Tech for Good, Unique Innovations, Academic Projects</i>")
					  );

				foreach($topics as $i=>$t){
					if($i%2 == 0){?>
				<li class="timeline-item">
					<div class="timeline-content-left">
						<div class="mont-600 timeline-title"><?php echo $t['name'];?></div>
						<p class="timeline-description os-400"><?php echo $t['description'];?></p>
					</div>
					<div class="timeline-marker"></div>
				<?php }else{ ?>
					<div class="timeline-content-right">
						<div class="mont-600 timeline-title"><?php echo $t['name'];?></div>
						<p class="timeline-description os-400"><?php echo $t['description'];?></p>
					</div>
				</li>
				<?php }
				}
				if(count($topics)%2 == 1){
					echo "</div></li>";
				}?>
			</ul>
		</div>
	</div>
</section>
<section id="partners" class="mx-auto py-5 col-lg-11">
		<div class="row mt-4">
		    <div class="h1 mx-5 mont-700">Community partners</div>
	    </div>
	    <div class="row px-5 mx-auto">
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
		        <a href="https://chat.whatsapp.com/EumQJzpf1kz8P9w3ZnI7le" target="_blank">
		           <img src="/assets/images/partners/tac.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="http://linkedin.com/company/graphql-foundation" target="_blank">
		           <img src="/assets/images/partners/gql.png" class="w-75">
	           </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
    		    <a href="https://buildory.online" target="_blank">
    		        <img src="/assets/images/partners/buildory.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://chat.whatsapp.com/Bc9xIAVdXAh8KLiyZjqEvO" target="_blank">
    		        <img src="/assets/images/partners/rh.jpg" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://www.meetup.com/surrealdb-hyderabad/" target="_blank">
    		        <img src="/assets/images/partners/srdb.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://www.linkedin.com/company/techbeatly/" target="_blank">
    		        <img src="/assets/images/partners/tb.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="http://inferenceops.io" target="_blank">
    		        <img src="/assets/images/partners/io.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://www.linkedin.com/company/gamedoora/" target="_blank">
    		        <img src="/assets/images/partners/gd.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://chat.whatsapp.com/EazGR2r9TChE7a1rLzBxV8?mode=gi_t" target="_blank">
    		        <img src="/assets/images/partners/osw.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://tr.ee/CZmfPak7v6" target="_blank">
    		        <img src="/assets/images/partners/thm.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://www.linkedin.com/company/kotlin-user-group-pune/" target="_blank">
    		        <img src="/assets/images/partners/kpn.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://www.linkedin.com/company/ethereum-foundation/" target="_blank">
    		        <img src="/assets/images/partners/dc.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://chat.whatsapp.com/JLeiV0pLNky7350iznfD8B" target="_blank">
    		        <img src="/assets/images/partners/mr.jpg" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://chat.whatsapp.com/IbVw7nTgNSB4xr9WrobDFn" target="_blank">
    		        <img src="/assets/images/partners/ld.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://www.linkedin.com/company/agentic-ai-foundation/" target="_blank">
    		        <img src="/assets/images/partners/aaf.jpg" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://in.linkedin.com/company/docker-community-pune" target="_blank">
    		        <img src="/assets/images/partners/dcp.png" class="w-75">
		        </a>
		    </div>
		    <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://in.linkedin.com/company/cncg-pune" target="_blank">
    		        <img src="/assets/images/partners/cnc.png" class="w-75">
		        </a>
		    </div>		    
            <div class="col-lg-2 col-6 px-3 mx-auto align-content-center text-center">
                <a href="https://kcdpune.com/" target="_blank">
    		        <img src="/assets/images/partners/kdc.png" class="w-75">
		        </a>
		    </div>
	    </div>
</section>

<section id="news" class="mx-auto py-5 col-lg-11">
		<div class="row mt-4">
		    <div class="h1 mx-5 mont-700">News</div>
	    </div>
	    <div class="row">
		    <div class="col-lg-6 px-5 mx-auto">
                 <p class="os-400"><span class="h6 mont-700">Sep 10, 2026</span> DevConf.IN 2027 <a href="https://pretalx.devconf.info/devconf-in-2027/cfp">CfP</a> is open and the deadline to submit your proposal is November 8, 2026.</p>
                 <p class="os-400"><span class="h6 mont-700">Aug 27, 2026</span> DevConf.IN 2027 dates announced: February 26-27, 2027.</p>
                 <p class="os-400"><span class="h6 mont-700">Feb 13 - 14, 2026</span> DevConf.IN 2026 (<a href="https://www.youtube.com/playlist?list=PLU1vS0speL2Z6ye8yTW9lWG-GlairkWA0" target="_blank">Session Recordings</a>, <a href="https://pretalx.devconf.info/devconf-in-2026/schedule/" target="_blank">Schedule</a>, <a href="https://photos.google.com/share/AF1QipMtlpwkyo5cSjd7EObD6PiETPAW5_VXFcy-POYdCX3F4an6F_XpBO0Kq_btNEoU5g?key=VUZ5MEVPQU5JM3Z4S2pHZlRkV2cyZXViSk1WSzZn" target="_blank">Conference Photos</a>)</p>
                 
                 
                 
		    </div>
		    <div class="col-lg-4 px-5 mx-auto">
	            <form action="https://devconf.us5.list-manage.com/subscribe/post?u=ad2f341fc41f78b232f2765e6&amp;id=1892c1125f&amp;f_id=003c41edf0" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate px-2 py-3 bordered text-center" target="_blank" novalidate>
                    <div class="h3 mont-700">Sign up for newsletter</div>
                    <div class="mc-field-group">
                        <input type="email" value="" name="EMAIL" class="required email p-2" id="mce-EMAIL" placeholder="Email address">
                        <div style="position: absolute; left: -5000px;" aria-hidden="true"><input type="text" name="b_ad2f341fc41f78b232f2765e6_1892c1125f" tabindex="-1" value=""></div>
                        <input type="submit" value="Subscribe" name="subscribe" id="mc-embedded-subscribe" class="px-4 py-2 mont-400">
                    </div>
                </div>
                </form>
		    </div>
</section>

<section id="hotels" class="mx-auto py-5 col-lg-11">
		<div class="row mt-4">
		    <div class="h1 mx-5 mont-700">Recommended places to stay</div>
	    </div>
	    <div class="row">
		    <div class="col-lg-12 px-5 mx-auto">
                 <p class="os-400">More details are coming soon.</p>
<!--                 <p class="os-400">JW Marriott<br><a href="https://www.marriott.com/en-us/hotels/pnqmc-jw-marriott-hotel-pune/overview/?scid=f2ae0541-1279-4f24-b197-a979c79310b0" target="_blank">website</a> | <a href="https://maps.app.goo.gl/RUsTpjDtBbxgwWHv9" target="_blank">location</a> | INR 16k-18k per night | 6 km (20 min) from venue</p>
                 <p class="os-400">The Pride Hotel<br><a href="https://www.pridehotel.com/pride-hotel-pune/" target="_blank">website</a> | <a href="https://maps.app.goo.gl/EPHfLKXyX8iSY2Nc9" target="_blank">location</a> | INR 12k-14k per night | 7 km (25 min) from venue</p>
                 <p class="os-400">Ramee Grand<br><a href="https://rameehotels.com/ramee-grand-hotel-and-spa-pune/" target="_blank">website</a> | <a href="https://maps.app.goo.gl/3LAfNvZLwR3QmGg66" target="_blank">location</a> | INR 7k-8k per night | 5 km (20 min) from venue</p>
                 <p class="os-400">Hotel Centro<br><a href="https://centrohotels.in/" target="_blank">website</a> | <a href="https://maps.app.goo.gl/U4eqd7jJ7MyjNukNA" target="_blank">location</a> | INR 5k-6k per night | 6.5 km (25 min) from venue</p>
                 <p class="os-400">Tarawade Clarks Inn<br><a href="https://www.theclarkshotels.com/tarawade-clarks-inn-pune/" target="_blank">website</a> | <a href="https://maps.app.goo.gl/n5ZPkSWMzrxH7X8LA" target="_blank">location</a> | INR 4k-5k per night | 5 km (20 min) from venue</p>
                 <p class="os-400">Sharman Suites<br><a href="https://sharmansuites.com/" target="_blank">website</a> | <a href="https://maps.app.goo.gl/KBhmstJLEih9ndT1A" target="_blank">location</a> | Distance: 4 km (~15 min from venue)</p>
                 <p class="os-400">Hotel Royalty<br><a href="http://www.hotel-royalty.com/contactus.html" target="_blank">website</a> | <a href="https://maps.app.goo.gl/1eFXugZyG2NqGZGd6" target="_blank">location</a> | Distance: 4 km (~15 min from venue)</p>-->                 
		    </div>
</section>

<section class="col-12 px-0 mt-5" style="height: 450px;" id="map">
<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7566.493161954868!2d73.815111!3d18.517756000000002!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bf0036344f9d%3A0x1441cedfd4298760!2sVyas%20Building!5e0!3m2!1sen!2sus!4v1769180837743!5m2!1sen!2sus" width="100%" height="450" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
</section>

@endsection

@include('_layouts.footerin')
