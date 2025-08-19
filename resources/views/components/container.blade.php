<div {{ $attributes->merge(['class' => 'container']) }}>
    {{ $slot }}
</div>

<style>
    .container {
        max-width: 600px;
        margin: 0 auto;
        padding: 40px 20px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 768px) {
        .container {
            padding: 30px 15px;
        }
    }
</style>