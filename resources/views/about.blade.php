@extends('layouts.guest.app')

@section('title', 'About')
@section('meta_description', 'Creativa Studio helps businesses and individuals turn ideas into clear, distinctive visual identities.')
@section('hero_title', 'About Creativa Studio')
@section('hero_subtitle', 'A creative partner for meaningful visual communication')

@section('content')

        <div id="fh5co-about" class="fh5co-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-md-pull-4 img-wrap animate-box" data-animate-effect="fadeInLeft">
                        <img src="{{ asset('assets-admin/images/hero_1.jpg') }}" alt="Creativa Studio design workspace">
                    </div>
                    <div class="col-md-5 col-md-push-1 animate-box">
                        <div class="section-heading">
                            <h2>Our Studio</h2>
                            <p>Creativa Studio helps businesses and individuals turn ideas into clear, distinctive
                                visual identities. Our work spans branding, graphic design, UI/UX, and illustration,
                                shaped around each project's goals and audience.</p>
                            <p>We work collaboratively from discovery and concept development through refinement and
                                delivery, keeping communication open at every stage.</p>
                            <p><a href="#fh5co-timeline" class="btn btn-primary btn-outline">How We Work</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="fh5co-timeline">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-md-offset-0">
                        <ul class="timeline animate-box">
                            <li class="timeline-heading text-center animate-box">
                                <div>
                                    <h3>Our Creative Process</h3>
                                </div>
                            </li>
                            <li class="animate-box timeline-unverted">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Understand the Brief</h3>

                                    </div>
                                    <div class="timeline-body">
                                        <p>We learn about the client's goals, audience, preferences, and project
                                            requirements before exploring visual directions.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="timeline-inverted animate-box">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Explore Concepts</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>Ideas are translated into considered concepts that give the project a
                                            distinct and purposeful visual foundation.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="animate-box timeline-unverted">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Build the Visual System</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>We develop the selected direction into cohesive design elements, artwork,
                                            or digital experiences.</p>
                                    </div>
                                </div>
                            </li>

                            <br>
                            <li class="timeline-heading text-center animate-box">
                                <div>
                                    <h3>From Refinement to Delivery</h3>
                                </div>
                            </li>
                            <li class="timeline-inverted animate-box">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Review Together</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>Client feedback guides focused refinements so the final work stays aligned
                                            with the brief and intended audience.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="animate-box timeline-unverted">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Prepare Final Assets</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>Approved work is organized and prepared in the formats needed for print,
                                            digital use, or handoff.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="timeline-inverted animate-box">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Deliver the Project</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>We share the final files and clarify the practical details needed to put
                                            the creative work into use.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="animate-box timeline-unverted">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Keep the Conversation Open</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>We value lasting creative partnerships and clear communication beyond the
                                            final delivery.</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div id="fh5co-featured-testimony" class="fh5co-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 fh5co-heading">
                        <h2>What Guides Our Work</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <p>Thoughtful design begins with listening. We bring care, curiosity, and collaboration
                                    to every project, from the first conversation to the final handoff.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5 animate-box img-to-responsive">
                        <img src="{{ asset('assets-admin/images/person_1.jpg') }}" alt="Creativa Studio creative team">
                    </div>
                    <div class="col-md-7 animate-box">
                        <blockquote>
                            <p>&ldquo;The best visual work comes from a shared understanding of the idea and the
                                people it is meant to reach.&rdquo;</p>
                            <p class="author"><cite>&mdash; Creativa Studio</cite></p>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>


        <div id="fh5co-started" class="fh5co-section animate-box" style="background-image: url('{{ asset('assets-admin/images/hero_1.jpg') }}');"
            data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
            <div class="container">
                <div class="row animate-box">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
                        <h2>Have a Creative Project?</h2>
                        <p>Tell us what you are hoping to create. Explore our services and start shaping a visual
                            solution that fits your goals.</p>
                        <p><a href="{{ route('menu') }}" class="btn btn-primary btn-outline">Explore Services</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

@endsection
