<x-layout title="Dashboard">
    <h2>Start creating content</h2>
    <div class="cards mb-4">
        <div class="panel panel-pad start-card">
            <span class="start-icon start-icon-pink"><x-icon name="users" /></span>
            <div>
                <h3>Create your first member</h3>
                <p class="text-muted-ghost mb-0">Add yourself or import members from CSV. Not available yet.</p>
            </div>
        </div>
        <div class="panel panel-pad start-card">
            <span class="start-icon start-icon-green"><x-icon name="edit" /></span>
            <div>
                <h3><a href="{{ route('posts.create') }}">Publish a post</a></h3>
                <p class="text-muted-ghost mb-0">Get familiar with the Ghost editor and start creating</p>
            </div>
        </div>
        <div class="panel panel-pad">
            <h3>Top members</h3>
            <ul class="list-unstyled mb-0">
                @foreach ($members as $member)
                    <li class="d-flex align-items-center gap-2 py-1"><x-icon name="user" /> {{ $member->name }} {{ $member->surname }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="cards">
        <div class="panel panel-pad">
            <h3>Customize your site design</h3>
            <p>Stand out from the crowd. Ghost lets you customize everything so you can create a publication that doesn't just look the same as what everyone else has.</p>
            <div class="d-flex flex-wrap gap-2">
                @foreach (['Brand settings', 'Email settings', 'Your theme'] as $setting)
                    <button type="button" class="btn btn-quiet" disabled title="Not available yet">{{ $setting }}</button>
                @endforeach
            </div>
        </div>
        <div class="panel panel-pad">
            <h3>Looking for help with Ghost features?</h3>
            <p>Our product knowledge is packed full of guides, tutorials, answers to frequently asked questions, tips for dealing with common errors, and much more.</p>
            <a href="https://ghost.org/help/" class="btn btn-quiet">Visit the help center</a>
        </div>
        @foreach ([
            ['behindTheMac.webp', 'How to start a successful membership business without a huge audience', 'You can gain serious momentum with your membership business, even with a smaller audience. Find your first 100 true fans, cultivate them, and build a fulfilling and thriving premium community.'],
            ['CecilyFb2.webp', 'Discover writing worth reading', 'Looking for inspiration to build a paid publication and newsletter with tens of thousands of subscribers? The Browser is one of the most successful sites running on Ghost, giving people interesting things to ponder and fascinating ideas to discuss at dinner.'],
            ['find-your-niche.jpg', 'The unexpected (but proven) way to find your niche in the creator economy', 'Niche = focus. If you’re struggling to find your angle, chances are you’re closer than you think. When you do find your niche, it will practically feel like cheating.'],
        ] as [$image, $heading, $text])
            <div class="panel">
                <img src="{{ asset("images/icon_and_Images/$image") }}" alt="" loading="lazy">
                <div class="panel-pad"><h3>{{ $heading }}</h3><p class="mb-0">{{ $text }}</p></div>
            </div>
        @endforeach
    </div>
</x-layout>
