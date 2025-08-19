@extends('linktree.layouts.app')

@section('content')
    <x-container>
        <x-avatar :src="$avatar" />

        <x-profile-description :name="$name" :description="$description" />

        @foreach($links as $link)
            <x-button>
                {{ $link['title'] }}
            </x-button>
        @endforeach

        <x-social-icons-section>
            @foreach($socialIcons as $socialIcon)
                <x-social-icon :icon="$socialIcon['icon']" :url="$socialIcon['url']" />
            @endforeach
        </x-social-icons-section>
    </x-container>
@endsection