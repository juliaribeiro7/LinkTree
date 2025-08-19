@props(['src' => 'https://via.placeholder.com/150', 'alt' => 'Avatar do usuário'])

<div class="avatar-container">
    <img src="{{ $src }}" alt="{{ $alt }}" class="avatar-img">
</div>

<style>
    .avatar-container {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }

    .avatar-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #f48fb1; /* Rosa claro */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
</style>