<button {{ $attributes->merge(['class' => 'btn-default']) }}>
    {{ $slot }}
</button>

<style>
    .btn-default {
        display: block;
        width: 100%;
        padding: 12px 0;
        margin: 8px 0;
        background-color: #f06292; /* Rosa médio */
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        font-weight: 500;
        text-align: center;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn-default:hover {
        background-color: #ec407a; /* Rosa mais escuro no hover */
    }
</style>