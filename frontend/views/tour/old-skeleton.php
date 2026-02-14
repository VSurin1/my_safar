<div class="skeleton-card-final">
    <div class="skeleton-image"></div>
    <div class="skeleton-details">
        <div class="skeleton-header">
            <div class="skeleton-title"></div>
        </div>
        <div class="skeleton-features">
            <div class="skeleton-feature"></div>
            <div class="skeleton-feature"></div>
            <div class="skeleton-feature"></div>
            <div class="skeleton-feature"></div>
            <div class="skeleton-feature"></div>
            <div class="skeleton-feature"></div>
            <div class="skeleton-feature"></div>
            <div class="skeleton-feature"></div>
        </div>
        <div class="skeleton-hotels">
            <div class="skeleton-hotel"></div>
            <div class="skeleton-hotel"></div>
        </div>
        <div class="skeleton-icons">
            <div class="skeleton-icon"></div>
            <div class="skeleton-icon"></div>
            <div class="skeleton-icon"></div>
            <div class="skeleton-icon"></div>
            <div class="skeleton-icon"></div>
        </div>
    </div>
    <div class="skeleton-flights">
        <div class="skeleton-flight-time"></div>
        <div class="skeleton-flight-time"></div>
        <div class="skeleton-flight-time"></div>
        <div class="skeleton-flight-time"></div>
    </div>
    <div class="skeleton-price-block">
        <div class="skeleton-price"></div>
    </div>
</div>

<?php if (!empty($style)) { ?>

<style>
    .skeleton-card-final {
        display: flex;
        justify-content: space-between;
        background-color: #f7f7f7;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 12px;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        width: 100%;
        z-index: 55555555;
    }

    .skeleton-image, .skeleton-title, .skeleton-feature, .skeleton-hotel,
    .skeleton-icon, .skeleton-flight-time, .skeleton-price {
        background: linear-gradient(180deg, #e0e0e0 30%, #f5f5f5 50%, #e0e0e0 70%);
        background-size: 100% 200%;
        animation: loading-gradient-vertical 3.5s infinite;
    }

    .skeleton-image {
        width: 260px;
        height: 225px;
        border-radius: 8px;
    }

    .skeleton-details {
        flex-grow: 2;
        margin-left: 20px;
        margin-right: 20px;
    }

    .skeleton-header {
        margin-bottom: 15px;
    }

    .skeleton-title {
        width: 40%;
        height: 20px;
        margin-bottom: 10px;
        border-radius: 4px;
    }

    .skeleton-features {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 50px;
    }

    .skeleton-feature {
        width: 100px;
        height: 20px;
        border-radius: 4px;
    }

    .skeleton-hotels {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }

    .skeleton-hotel {
        width: 150px;
        height: 20px;
        border-radius: 4px;
    }

    .skeleton-icons {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
        justify-content: flex-end;
    }

    .skeleton-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
    }

    .skeleton-flights {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .skeleton-flight-time {
        width: 210px;
        height: 40px;
        border-radius: 4px;
    }

    .skeleton-price-block {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        margin-left: 20px;
    }

    .skeleton-price {
        width: 250px;
        height: 100%;
        border-radius: 8px;
    }


    @keyframes loading-gradient-vertical {
        0% {
            background-position: 0 200%;
        }
        100% {
            background-position: 0 -200%;
        }
    }


    @media (max-width: 1200px) {
        .skeleton-flights, .skeleton-hotels, .skeleton-price-block {
            display: none;
        }
    }

    @media (max-width: 800px) {
        .skeleton-image {
            width: 50%;
        }
        .skeleton-feature {
            width: 100px;
        }
    }

    @media (max-width: 600px) {
        .skeleton-image {
            display: none;
        }
        .skeleton-details {
            flex-grow: 1;
            margin-left: 10px;
            margin-right: 10px;
        }
    }
</style>

<?php } ?>