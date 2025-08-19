@props(['icon' => 'fab fa-instagram', 'url' => '#'])

<a href="{{ $url }}" class="social-icon" target="_blank">
    <i class="{{ $icon }} fa-lg"></i>
</a>

<style>
    .social-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        margin: 0 10px;
        color: #f06292; /* Rosa médio */
        transition: color 0.3s ease;
    }

    .social-icon:hover {
        color: #ec407a; /* Rosa mais escuro no hover */
    }
</style>