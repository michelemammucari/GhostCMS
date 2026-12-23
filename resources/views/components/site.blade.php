@props(['heading' => 'h1'])
<div class="site-hero">
    <nav class="site-nav" aria-label="Site">
        <a href="{{ route('site.public') }}">HOME</a>
        <span aria-disabled="true">TAG</span>
        <span aria-disabled="true">AUTHOR</span>
        <a href="https://ghost.org/help/">HELP</a>
    </nav>
    <div class="site-hero-body">
        <img src="{{ asset('images/icon_and_Images/lightLogo.png') }}" alt="Ghost" width="464" height="149">
        <p>Install Ghost CMS in MacOS</p>
    </div>
</div>
<div class="site-body">
    <div class="site-lead">
        <img src="{{ asset('images/icon_and_Images/imageGhost.webp') }}" alt="">
        <div>
            <{{ $heading }}>Install Ghost CMS in MacOS</{{ $heading }}>
            <p>Welcome, it's great to have you here. We know that first impressions are important, so we've populated your new site with some initial getting started posts that will help you get familiar with everything in no time.</p>
        </div>
    </div>
    <h2 class="visually-hidden">Getting started</h2>
    <div class="site-grid">
        @foreach ([
            ['publishing-options', 'Customizing your brand and design settings', 'How to tweak a few settings in Ghost to transform your site from a generic template to a custom brand with style and personality.'],
            ['writing-posts-with-ghost', 'Writing and managing content in Ghost, an advanced guide', 'A full overview of all the features built into the Ghost editor, including powerful workflow automations to speed up your creative process.'],
            ['creating-a-custom-theme', 'Building your audience with subscriber signups', "How Ghost allows you to turn anonymous readers into an audience of active subscribers, so you know what's working and what isn't."],
            ['organizing-your-content', 'Selling premium memberships with recurring revenue', 'For creators and aspiring entrepreneurs looking to generate a sustainable recurring revenue stream from their creative work, Ghost has built-in payments allowing you to create a subscription commerce business.'],
            ['admin-settings', 'How to grow your business around an audience', 'A guide to collaborating with other staff users to publish, and some resources to help you with the next steps of growing your business.'],
            ['app-integrations', 'Setting up apps and custom integrations', 'Work with all your favorite apps and tools or create your own custom integrations using the Ghost API.'],
        ] as [$image, $title, $text])
            <div>
                <img src="{{ asset("images/icon_and_Images/$image.webp") }}" alt="" loading="lazy">
                <h3>{{ $title }}</h3>
                <p>{{ $text }}</p>
            </div>
        @endforeach
    </div>
</div>
