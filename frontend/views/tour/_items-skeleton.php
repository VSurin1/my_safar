<div class="search__item search__item__today rebrand-search__item skeleton">
    <div class="rebrand-search__item-inner">
        <div class="rebrand-search__image skeleton-box"></div>

        <div class="rebrand-search__info">
            <div class="rebrand-search__title skeleton-box" style="width: 60%; height: 22px;"></div>

            <div class="rebrand-search__content">
                <ul class="rebrand-search__list">
                    <li class="skeleton-box" style="width: 80%; height: 18px;"></li>
                    <li class="skeleton-box" style="width: 70%; height: 18px;"></li>
                    <li class="skeleton-box" style="width: 65%; height: 18px;"></li>
                </ul>

                <div class="rebrand-search__hotel">
                    <div class="hotels__button skeleton-box" style="width: 272px; height: 59px;"></div>
                </div>
            </div>

            <div class="rebrand-search__more-block skeleton-box" style="width: 140px; height: 18px; margin-top: 15px;"></div>
        </div>

        <div class="rebrand-search__price">
            <div class="price skeleton-box" style="width: 120px; height: 24px; text-align: right;"></div>
            <div class="price-note skeleton-box" style="width: 150px; height: 16px; margin-top: 10px; text-align: right;"></div>
            <div class="buy-button skeleton-box" style="width: 180px; height: 36px; margin-top: 15px; text-align: right;"></div>
            <div class="available skeleton-box" style="width: 120px; height: 18px; margin-top: 10px; text-align: right;"></div>
        </div>
    </div>
</div>

<?php if (!empty($style)) { ?>

<style>
    .skeleton-box {
        background: linear-gradient(100deg, #f0f0f0 30%, #e2e2e2 50%, #f0f0f0 70%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s infinite linear;
        border-radius: 4px;
    }

    .skeleton-box.short {
        width: 60%;
        height: 22px;
    }
    .skeleton-box.medium {
        width: 70%;
        height: 18px;
    }
    .skeleton-box.wide {
        width: 120px;
        height: 24px;
    }
    .skeleton-box.small {
        width: 140px;
        height: 18px;
    }
    .skeleton-box.button {
        width: 180px;
        height: 36px;
    }

    .margin-top {
        margin-top: 15px;
    }
    .margin-top-small {
        margin-top: 10px;
    }

    .skeleton * {
        pointer-events: none;
        user-select: none;
    }

    @keyframes skeleton-loading {
        0% {
            background-position: 200% 0;
        }
        100% {
            background-position: -200% 0;
        }
    }

    .skeleton-price {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: flex-start;
        text-align: right;
        gap: 10px;
    }
</style>

<?php } ?>