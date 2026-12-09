@extends('_layouts.page')

@section('social')
<meta property="og:title" content="DevConf.CZ | Brno, Czechia">
<meta property="og:site_name" content="DevConf.CZ">
<meta property="og:description" content="DevConf are free and open, annual, open-source community conferences for community contibutors, sponsored by Red Hat.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://devconf.info">
<meta property="og:image" content="https://devconf.info/assets/images/devconf-cz-social.png">
<meta property="twitter:image" content="https://devconf.info/assets/images/devconf-cz-social.png">
@endsection

@section('css')
<link rel="stylesheet" href="{{ mix('css/site.css', 'assets/build') }}">
<link rel="stylesheet" href="{{ mix('css/timeline.css', 'assets/build') }}">
@endsection

@section('title')
<title>DevConf.CZ 2027</title>
@endsection


@section('body')
<header class="masthead min-vh-100">
	<nav class="mb-1 navbar navbar-expand-lg navbar-dark fixed-top">
		<span class="nav-brand"><a href="#" class="home"><img src="/assets/images/devconf-logo-cz-reverse.svg" alt="DevConf logo"></a></span>
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarMobile"
		    aria-controls="navbarMobile" aria-expanded="false" aria-label="Toggle navigation">
		    <span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarMobile">
			<ul class="navbar-nav ml-auto pr-5">
				<li class="nav-item active px-3">
					<a href="#about" class="nav-link local">About</a>
				</li>
                <li class="nav-item active px-3">
                    <a href="#themes" class="nav-link local">Conference Themes</a>
                </li>
				<li class="nav-item active px-3">
					<a href="#news" class="nav-link local">News</a>
				</li>
				<li class="nav-item active px-3">
					<a href="/cz/schedule" class="nav-link local">Schedule</a>
				</li>
				<li class="nav-item active px-3">
					<a href="#travel" class="nav-link local">Getting to Brno</a>
				</li>
				<li class="nav-item active px-3">
					<a href="/cz/hotels" class="nav-link local">Hotels</a>
				</li>
                <li class="nav-item active px-3">
                    <a href="/cz/blog" class="nav-link local">Blog</a>
                </li>
				<li class="nav-item active px-3">
					<a href="/cz/faq" class="nav-link local">FAQ</a>
				</li> 
				<li class="nav-item active px-3">
					<a href="/coc" class="nav-link local" target="_blank">Policies</a>
				</li>
			</ul>
		</div>
	</nav>
	<div class="row mr-0 mt-5" style="height: 85%">
		<div class="col-lg-1 border-right text-center pr-0">
			<a href="mailto:info@devconf.cz" target="_blank" title="Mail"><img src="/assets/images/mail.svg" alt="mail" class="social-icon"></a>
            <a href="https://fosstodon.org/@devconf_cz" target="_blank" title="Fosstodon"><img src="/assets/images/fosstodon.svg" alt="fosstodon" class="social-icon"></a>
			<a href="https://twitter.com/devconf_cz" target="_blank" title="Twitter"><img src="/assets/images/twitter.svg" alt="twitter" class="social-icon"></a>
			<a href="https://www.linkedin.com/company/102081562/admin/feed/posts/" target="_blank" title="LinkedIn"><img src="/assets/images/linkedin.svg" alt="linkedin" class="social-icon"></a>
			<a href="https://matrix.to/#/#2027:devconf.cz" target="_blank" title=""><img src="/assets/images/matrix.svg" alt="matrix" class="social-icon"></a>
			<a href="https://www.youtube.com/channel/UCmYAQDZIQGm_kPvemBc_qwg" target="_blank" title="YouTube"><img src="/assets/images/youtube.svg" alt="youtube" class="social-icon"></a>
			<a href="https://github.com/devconfcz/devconf" target="_blank" title="Git Hub"><img src="/assets/images/github.svg" alt="github" class="social-icon"></a>
		</div>
		<div class="col-lg-10 h-100 px-0">
                	<div style="padding: 5% 0 0 0">
                        	<img src="/assets/images/devconf-logo-cz-reverse.svg" alt="DevConf logo" class="text-logo">
                        	<img src="/assets/images/devconf-abstract.svg" alt="DevConf abstract logo" class="abstract-logo">
                        </div>
			<div class="heading-text mont-400 h5 pb-2 pb-lg-5">
				open source community conference
			</div>
<!--            <div class="mini-stamp d-none d-lg-block">
                <span class="mont-700">MINI</span><br>LOCAL<br>IN-PERSON<br>CONFERENCE
            </div> 
            <div style="padding: 0 0 0 3rem" class="my-1 d-lg-none">
                <div class="mini-chip">
                    <span class="mont-700">MINI</span> LOCAL IN-PERSON CONFERENCE
                </div>
            </div>-->

            
            <div class="row py-5">
			    <div class="col-xl-6">
			        <div class="heading-text mont-700 h1">
				        June 17-18, 2027
			        </div>
			        <div class="heading-text mont-700 h4">
                        <a href="#map" class="nav-link local d-inline-block" style="color: white; padding: 0px"><i class="fa fa-map-marker"></i> FIT BUT | Brno, Czech Republic</a>
                    </div> 
                    <div class="heading-text mt-3 pt-1">
                      <a href="https://pretalx.devconf.info/devconf-cz-2027/cfp" class="nav-link local border p-3 h2 mont-700" target="_blank" style="border-width: 3px !important;">Call for Proposals</a>
                    </div>
                    <div class="heading-text mont-400 h5 pb-3">
                         <br>Submit your proposals by February 21, 2027.
        			</div> 
        		</div>	    
   		    </div>
<!--        <div class="road-timeline-big">
            <ul class="timeline timeline-centered">
			<?php

				$roadmap = array(
                        array("name"=>"Jan 18, 2023", "next"=>false),
                        array("name"=>"DevConf.CZ 2023 CfP opens", "description"=>"", "next"=>false),
                        array("name"=>"Mar 17, 2023", "next"=>false),
                        array("name"=>"DevConf.CZ 2023 CfP closes", "description"=>"", "next"=>false),
                        array("name"=>"Mar 31, 2023", "next"=>false),
                        array("name"=>"DevConf.cz Mini", "description"=>"Brno", "next"=>false),
                        array("name"=>"Apr, 2023", "next"=>false),
                        array("name"=>"DevConf.CZ 2023 schedule published", "description"=>"", "next"=>false),
                        array("name"=>"Apr, 2023", "next"=>false),
                        array("name"=>"DevConf.CZ 2023 registration opens", "description"=>"", "next"=>false),
                        array("name"=>"Jun 16-18, 2023", "next"=>true),
                        array("name"=>"DevConf.CZ 2023", "description"=>"Brno/Hybrid", "next"=>true),
                        array("name"=>"Oct/Nov, 2023", "next"=>false),
                        array("name"=>"DevConf.cz Mini", "description"=>"Brno", "next"=>false),
					  );

				foreach($roadmap as $i=>$t){
					if($i%2 == 0){?>
                <?=($t['next']?"<div class='next-tag-big mont-700'>next</div>":"")?>
				<li class="timeline-item">
					<div class="timeline-content-left">
						<div class="<?=($t['next']?"mont-700":"mont-400")?> timeline-title"><?php echo $t['name'];?></div>
					</div>
					<div class="timeline-marker"></div>
				<?php }else{ ?>
					<div class="timeline-content-right">
						<div class="<?=($t['next']?"mont-700":"mont-400")?> timeline-title"><?php echo $t['name'];?></div>
						<p class="timeline-description <?=($t['next']?"os-700":"os-400")?>"><?php echo $t['description'];?></p>
					</div>
				</li>
				<?php }
				}
				if(count($roadmap)%2 == 1){
					echo "</div></li>";
				}?>
			</ul>
            </div>
-->
		</div>
	</div>
</header>
<!--<section class="mx-auto col-lg-11 roadmap-section">
    <div class="row pt-5">
        <div class="col-xs-10 col-xs-offset-1 col-sm-10 col-sm-offset-2 mx-auto">
            <ul class="timeline timeline-centered">
			<?php

				foreach($roadmap as $i=>$t){
					if($i%2 == 0){?>
                
				<li class="timeline-item">
					<div class="timeline-content-left">
						<div class="<?=($t['next']?"mont-700":"mont-400")?> timeline-title"><?=($t['next']?"<div class='next-tag-mobile mont-700'>next</div>":"")?><?php echo $t['name'];?></div>
					</div>
					<div class="timeline-marker"></div>
				<?php }else{ ?>
					<div class="timeline-content-right">
						<div class="<?=($t['next']?"mont-700":"mont-400")?> timeline-title"><?=($t['next']?"<div class='next-tag mont-700'>next</div>":"")?><?php echo $t['name'];?></div>
						<p class="timeline-description <?=($t['next']?"os-700":"os-400")?>"><?php echo $t['description'];?></p>
					</div>
				</li>
				<?php }
				}
				if(count($roadmap)%2 == 1){
					echo "</div></li>";
				}?>
			</ul>
        </div>
    </div>
</section> -->
<section id="about" class="mx-auto col-lg-11">
	<div class="row mt-4 py-5">
		<div class="col-lg-4 mx-5 mb-5 text-center">
			<img src="/assets/images/devconf-d-brno.png" class="mw-100" alt="DevConf image asset">
		</div>
		<div class="col-lg-6 px-5">
			<h1 class="mont-700 underline pb-4">About DevConf</h1>
			<div class="os-400">
                <p><strong>DevConf.CZ</strong> is an annual, free, Red Hat-sponsored technology conference for users, operators, administrators, and contributors to Free and Open Source technologies.</p>

               <!-- <p><strong>DevConf.cz Mini</strong> is a bi-annual, highly focused, local, in-person version of DevConf.cz. It offers an opportunity to return to our conference themes in a smaller setting and establishes a platform
                   for the Czech Republic and EMEA based community to sync, share and hack on upstream projects together.</p>-->

				<p>There is no admission or ticket charge for DevConf.CZ events. However, you are required to complete a free registration. Watch this site for updates about registration.</p>

                <p>We are committed to fostering an open and welcoming environment at our conference.
                   We set expectations for inclusive behavior through our code of conduct and media policies, and are prepared to enforce these.</p>
			</div>
	    </div>
    </div>
</section>

<!--<section id="registration" class="mx-auto col-lg-11">
    <div class="mt-4 py-5">
    	<h1 class="mont-700 underline pb-4">Registration</h1>
        
        <link rel="stylesheet" type="text/css" href="https://pretix.eu/devconf/devconfcz2026/widget/v2.css" crossorigin>
        <script type="text/javascript" src="https://pretix.eu/widget/v2.en.js" async crossorigin></script>

        <pretix-widget event="https://pretix.eu/devconf/devconfcz2026/"></pretix-widget>
        <noscript>
           <div class="pretix-widget">
               <div class="pretix-widget-info-message">
                    JavaScript is disabled in your browser. To access our ticket shop without JavaScript, please <a target="_blank" rel="noopener" href="https://pretix.eu/devconf/devconfcz2026/">click here</a>.
                </div>
           </div>
        </noscript>
    </div>
</section> -->

<section id="themes" class="mx-auto col-lg-11">
    <div class="row mt-4 py-5">
    	<div class="row w-100">
	    	<div class="h1 mx-5 mont-700">Conference Themes</div>
    	</div>
	    <div class="row py-4">
		    <div class="col-xs-10 col-xs-offset-1 col-sm-10 col-sm-offset-2 mx-auto">
			    <ul class="timeline timeline-centered">
			<?php

				$topics = array(
						array("name"=>"Cloud, Hybrid Cloud, and Hyperscale Infrastructure", "description"=>"Topics around Kubernetes, containers, and virtualization that power anything from small private clouds to large data centers. It should focus on best practices for infrastructure management, operations at scale, high availability, and resource efficiency. Proposals are welcome on networking, storage, security in multi-cloud and distributed environments, and infrastructure for AI workloads - including orchestrating fleets of agents, distributing agentic workloads, and observability in agentic systems.<br><br>Key words: <i>Containers, Kubernetes, KubeVirt, KVM, OpenStack, Cloud Native, Scalability, Availability, Data Center, Private Clouds, Public Cloud, Hybrid Cloud, Virtualization, Agent Orchestration</i>"),
                        array("name"=>"Artificial Intelligence, Open Research, and Academic Collaboration", "description"=>"Track for artificial intelligence, machine learning and data science. Showcasing novel technologies related to building, training, evaluating, or scaling models and AI pipelines - from production MLOps and inference optimization to experimental architectures. Proposals should present advancements in the field, not applications, AI tool demonstrations or AI-enabled workflows – these belong to the other tracks according to the field of application/use.<br><br>Furthermore, research and innovations in any other field can be submitted to this track. This explicitly includes showcasing your own open source research, academic research cooperations as well as student theses (Bachelor’s/Master’s/PhD).<br><br>Key words: <i>Open Data Hub, LLM, PyTorch, llama.cpp, vLLM, llm-d, KServe, Kubeflow, MLflow, MLOps, Inference, Model Evaluation, Open-Weight Models, Applied Research, Student Theses, Master’s Theses, Bachelor’s Theses, Industry–Academia Collaboration</i>"),
                        array("name"=>"Linux Distributions, Operating Systems, and Edge", "description"=>"Everything related to Linux-based operating systems with a focus on Fedora Linux, Fedora Hummingbird Linux, CentOS Stream, CoreOS, and Fedora Atomic Desktops and downstream derivatives. Topics can include the operating system or new technologies and features such as bootable images, immutable systems, dnf5, Konflux, edge, and automotive. All levels are welcome, from kernel and hardware, through operating system components and desktop news. Tools and processes for building distributions are also a great fit.<br><br>Key words: <i>Operating Systems, Kernel, Edge, Automotive/SDV (software defined vehicle), Linux, dnf5, RPM, bootc, Fedora Hummingbird Linux, RISC-V</i>"),
                        array("name"=>"Agentic Development: Agents, Harnesses, and Skills", "description"=>"In an era of coding agents and AI-assisted development, how do we build sustainable workflows? This track focuses on the design of effective agents and coding assistants, local harness patterns, headless agent architecture, best practices for skill development, and agentic SDLC practices. We particularly welcome experience with contributing to existing open source projects, evaluating agent effectiveness, and reducing the burden on reviewers and maintainers. Comparisons with traditional development workflows and examples where agents were not effective are also welcome.<br><br>Key words: <i>Agents, Coding Assistants, Agentic SDLC, Headless Agents, Local Harnesses, Skills Development, Opencode, Pi</i>"),
                        array("name"=>"DevOps, CI/CD, and Automation", "description"=>"Topics related to DevOps culture and CALMS (Communication/Culture/Collaboration, Automation, Lean, Measurement/Metrics, Sharing); adding continuous integration, continuous delivery, and continuous deployment (CI/CD) into workflows; defining a release pipeline; automating developer environments; and building environments from developer sandboxes to production. It also includes Site Reliability Engineering (SRE) tools and best practices, chaos experiments, and testing strategies in integrated environments. We welcome proposals on how agentic systems reshape these practices - including agent-driven CI/CD and issue-to-PR workflows, agent-driven SRE practices, chaos engineering, and the role of AI in test failure analysis, test generation, and test selection.<br><br>Key words: <i>CALMS, Automation, DevOps, Ansible, AIOps, CI/CD, Tekton, ArgoCD, Konflux, SRE, Chaos Engineering, Monitoring, Observability, Agentic SRE, Integration testing, ephemeral environments, progressive delivery, GitOps, Infrastructure as Code, platform engineering, error budgets, agentic DevOps, human-in-the-loop, agentic resilience</i>"),
                        array("name"=>"Security and Compliance", "description"=>"This track focuses on the critical intersection of security, compliance, and the open source ecosystem. We explore the integration of security into the entire software development lifecycle, integrating \"Shift Everywhere\" principles, securing the software supply chain, and managing compliance in complex deployments. We specifically invite proposals that address implementation challenges of the Zero Trust, Post-Quantum Cryptography (PQC), Confidential Computing, and the dual role of AI/ML in both security automation and new threat vectors - including the surge of AI-driven CVEs, automated vulnerability triage, and protecting maintainers from report overload. The track also covers the governance of open source security, including the role of OSPOs, security education, and advocacy, as well as digital sovereignty and the impact of global legislation such as the EU Cyber Resilience Act (CRA).<br><br>Key words: <i>Remote Attestation, Policy as Code, PQC, Identity Management, MFA, Zero Trust, Data Governance, Digital sovereignty, CRA, DORA, NIS2, Confidential Computing, SBOM, SDLC, Vulnerability Management, Configuration Compliance, FIPS, Auditing, Supply Chain Security, OSPOs, AI Trust and AI Safety, Open Source Security Advocacy, Licensing</i>"),
                        array("name"=>"Open Source Teams, Leadership and Collaboration", "description"=>"This track explores how people work together to build software and sustain open source projects. We invite contributors bringing practical experience with technical leadership, agile and lean practices, mentoring, communication, and effective decision-making. Topics can include building resilient team cultures, supporting psychological safety and inclusion, sharing knowledge, and collaborating across teams and upstream communities. We also welcome experience with developing engineering skills in AI-assisted teams, mentoring new contributors, improving documentation and maintaining clear ownership and accountability as development workflows change.<br><br>Key words: <i>Agile Lean Principles, Continuous Improvement, Leadership, Culture, Collaboration, Facilitation, Coaching, Mentorship, Open Source Community, Community Building, Contributor Experience, Open Source Governance, Product Ownership, Change Management, Documentation, Decision Making, Strategic Thinking, Customer Feedback, Talent Development</i>"),
                        array("name"=>"Open Track", "description"=>"Open to any other topics that don't fall under the listed themes but relate to open source and communities! We welcome ideas for new projects, open hardware, and personal open source projects. Topics can also include open source in education and the public sector, procurement, and practical experience with adopting open alternatives. Other topics can include UX, design, hacking topics.<br><br>Key words: <i>Student Projects, Diploma Theses, Bachelor Theses, New Project Proposals, Academic Open Source, Public Sector Open Source, Open Source in Education, UX, UI, Design, Design Thinking, Hacking</i>")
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

<section id="news" class="mx-auto py-5 col-lg-11">
	<div class="row mt-4">
		<div class="h1 mx-5 mont-700">News</div>
	</div>
	<div class="row">
		<div class="col-lg-6 px-5 mx-auto">
             <p class="os-400"><span class="h6 mont-700">Dec 09, 2026</span> Call for Proposals (CfP) is open, submit your proposals by February 21, 2027</p>
             <p class="os-400"><span class="h6 mont-700">Nov 16, 2026</span> DevConf.CZ 2027 date announced: June 17-18, 2027</p>
             <p class="os-400"><span class="h6 mont-700">Jun 18-19, 2026</span> DevConf.CZ 2026</p>

		</div>
		<div class="col-lg-4 px-5 mx-auto">
		        <form action="https://devconf.us5.list-manage.com/subscribe/post?u=ad2f341fc41f78b232f2765e6&id=acab0ee8de" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate px-2 py-3 bordered text-center" target="_blank" novalidate>
                    <div class="h3 mont-700">Sign up for newsletter</div>
                    <div class="mc-field-group">
                        <input type="email" value="" name="EMAIL" class="required email p-2" id="mce-EMAIL" placeholder="Email address">
                        <div style="position: absolute; left: -5000px;" aria-hidden="true"><input type="text" name="b_25582686a9fc051afd5453557_189578c854" tabindex="-1" value=""></div>
                        <input type="submit" value="Subscribe" name="subscribe" id="mc-embedded-subscribe" class="px-4 py-2 mont-400">
                    </div>
                </div>
            </form>
		</div>
	</div>
</section>
<!--	<div class="row">
		<div class="col-xs-10 col-xs-offset-1 col-sm-10 col-sm-offset-2 mx-auto">
			This is the list of booths you can expect at DevConf.CZ this year. Get ready for some stickers and so much more!
			<ul class="timeline timeline-centered pt-5">
			<?php

				$booths = array(
						array("name"=>"Base48","description"=>""),
						array("name"=>"Ceph","description"=>""),
						array("name"=>"Fedora","description"=>""),
						array("name"=>"Foreman","description"=>"Friday and Saturday only"),
						array("name"=>"Integration Platform for Cloud-Native Application Development","description"=>"Friday and Saturday only"),
						array("name"=>"Kubernetes OKD","description"=>""),
						array("name"=>"Kubernetes native CI/CD with Tekton pipelines","description"=>"Friday and Saturday only"),
						array("name"=>"Learn to make games with CircuitPython ","description"=>"Saturday only"),
						array("name"=>"ManageIQ/Ansible","description"=>"Friday and Saturday only"),
						array("name"=>"Mozilla.cz","description"=>"Saturday and Sunday only"),
						array("name"=>"Prometheus","description"=>"Friday and Saturday only"),
						array("name"=>"Pulp","description"=>""),
						array("name"=>"Python","description"=>""),
						array("name"=>"RDO Project","description"=>""),
						array("name"=>"Red Hat Brno 3D print and open hardware lab ","description"=>""),
						array("name"=>"Red Hat Neurodiversity Community","description"=>""),
						array("name"=>"Red Hat Research","description"=>"Friday and Saturday only"),
						array("name"=>"Red Hat Talent Acquisition","description"=>""),
						array("name"=>"The oVirt Project","description"=>""),
						array("name"=>"The search for usable documentation","description"=>""),
						array("name"=>"Ubuntu","description"=>""),
						array("name"=>"UXD/Patternfly","description"=>"Friday and Saturday only"),

					  );

				foreach($booths as $i=>$t){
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
				if(count($booths)%2 == 1){
					echo "</div></li>";
				}?>
			</ul>
		</div>
	</div>
</section> -->
<section id="travel" class="mx-auto py-5 col-lg-11">
	<div class="row">
		<div class="mont-700 h1 underline position-relative mx-5 pb-4">How to get there?</div>
	</div>
	<div class="row py-4">
		<div class="col-xl-3 container card-body my-2 ml-xl-auto mr-xl-3" style="background: #ada3ff">
			<div class="row h-100 align-items-center">
				<div class="col text-center">
					<img src="/assets/images/travel-around.svg" class="my-4" alt="Getting around icon" style="height: 74px">
					<h2 class="mont-700 mb-0">Getting around Brno</h2>
					<div class="card-text os-400 pt-3">Brno has a 24 hour public transit system and the site is accessible by car.</div>
					<p class="card-text my-5">
						<a href="/cz/aroundbrno" class="border p-3 mont-700">MORE INFORMATION</a>
					</p>
				</div>
			</div>
		</div>
		<div class="col-xl-3 container card-body my-2 mx-xl-3" style="background: #4a4a7e">
			<div class="row h-100 align-items-center">
				<div class="col text-center">
					<img src="/assets/images/way-to.svg" class="my-4" alt="Getting to icon" style="height: 74px">
					<h2 class="mont-700 pb-4">Getting to Brno</h2>
					<div class="card-text os-400 pt-4">Brno is easily accessible by car, bus, train and plane.</div>
					<p class="card-text my-5">
						<a href="/cz/tobrno" class="border p-3 mont-700">MORE INFORMATION</a>
					</p>
				</div>
			</div>
		</div>
		<div class="col-xl-3 container card-body my-2 ml-xl-3 mr-xl-auto" style="background: #8e83e4">
			<div class="row h-100 align-items-center">
				<div class="col text-center">
					<img src="/assets/images/hotel.svg" class="my-4" alt="Hotel icon" style="height: 74px">
					<h2 class="mont-700 pb-4">Hotels</h2>
					<div class="card-text os-400 pt-4">Need a place to stay? We suggest these properties.</div>
					<p class="card-text my-5">
						<a href="/cz/hotels" class="border p-3 mont-700">MORE INFORMATION</a>
					</p>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="col-12 px-0 mt-5" style="height: 450px;" id="map">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5828.8794114720895!2d16.593681273902156!3d49.223568069664026!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x471294099dc06bbb%3A0xbfcf161b01a48b0d!2sFaculty%20of%20Information%20Technology%2C%20Brno%20University%20of%20Technology!5e0!3m2!1sen!2scz!4v1569001018524!5m2!1sen!2scz" width="100%" height="450" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
</section>
<a rel="me" href="https://fosstodon.org/@devconf_cz"></a>
@endsection

@include('_layouts.footercz')
