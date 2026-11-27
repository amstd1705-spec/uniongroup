@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset
<div class="people-grid">
    @foreach ($block['items'] as $person)
        <article class="person-card">
            <div class="person-avatar" aria-hidden="true"><svg class="icon"><use href="#icon-users"/></svg></div>
            <span class="person-role">{{ $person['role'] }}</span>
            <h3>{{ $person['name'] }}</h3>
            <p class="person-affiliation">{{ $person['affiliation'] }}</p>
            @isset($person['talk'])<p class="person-talk">{{ $person['talk'] }}</p>@endisset
        </article>
    @endforeach
</div>
