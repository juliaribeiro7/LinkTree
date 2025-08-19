@props(['name' => 'Nome do usuário', 'description' => 'Uma descrição onde o usuário pode falar sobre seu trabalho ou deixar informações que ache importante'])

<div class="profile-description">
    <h1 class="profile-name">{{ $name }}</h1>
    <p class="profile-bio">{{ $description }}</p>
</div>

<style>
    .profile-description {
        text-align: center;
        margin-bottom: 30px;
    }

    .profile-name {
        font-size: 24px;
        font-weight: 600;
        color: #ad1457; /* Rosa escuro */
        margin-bottom: 10px;
    }

    .profile-bio {
        font-size: 16px;
        color: #616161;
        max-width: 400px;
        margin: 0 auto;
        line-height: 1.5;
    }
</style>