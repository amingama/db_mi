<style>
    .id-card-cr80 {
        position: relative;
        width: 54mm;
        height: 85.6mm;
        aspect-ratio: 54 / 85.6;
        background: #ffffff;
        overflow: hidden;
        box-sizing: border-box;
        font-family: Arial, "Segoe UI", system-ui, sans-serif;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        user-select: none;
    }

    .id-card-cr80.is-landscape {
        width: 85.6mm;
        height: 54mm;
        aspect-ratio: 85.6 / 54;
    }

    .id-card-cr80 .id-card-template-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center center;
        display: block;
        pointer-events: none;
    }

    /* =========================================================================
       PORTRAIT FRONT (MI_oin_2.png - 54 x 85.6 mm)
       ========================================================================= */
    .id-card-cr80 .id-card-num-id {
        position: absolute;
        top: 25.4%;
        left: 20%;
        width: 59.4%;
        height: 7.2%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-weight: 800;
        font-size: 2.85mm;
        line-height: 1.1;
        color: #0b3c68;
        letter-spacing: 0.15mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        z-index: 2;
    }

    .id-card-cr80 .id-card-photo-box {
        position: absolute;
        top: 34.2%;
        left: 34.12%;
        width: 31.15%;
        height: 26.2%;
        aspect-ratio: 3 / 4;
        background: #f1f5f9;
        border: 0.35mm solid #0f172a;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        box-sizing: border-box;
    }

    .id-card-cr80 .id-card-photo-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
    }

    .id-card-cr80 .id-card-photo-initials {
        font-weight: 800;
        font-size: 5mm;
        color: #475569;
        letter-spacing: 0.3mm;
    }

    .id-card-cr80 .id-card-name {
        position: absolute;
        top: 61.5%;
        left: 8%;
        width: 84%;
        height: 6.2%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-weight: 800;
        font-size: 2.7mm;
        line-height: 1.12;
        color: #0f172a;
        overflow: hidden;
        word-break: break-word;
        z-index: 2;
    }

    .id-card-cr80 .id-card-kargo {
        position: absolute;
        top: 68.5%;
        left: 7%;
        width: 86%;
        height: 5.5%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-weight: 800;
        font-size: 2.35mm;
        line-height: 1.1;
        color: #ffffff;
        padding: 0 1.5mm;
        box-sizing: border-box;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        z-index: 2;
    }

    .id-card-cr80 .id-card-klasifikasaun {
        position: absolute;
        top: 74.4%;
        left: 10%;
        width: 80%;
        height: 4.5%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-weight: 700;
        font-size: 2.2mm;
        line-height: 1.12;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        z-index: 2;
    }

    /* Data Valido directly below Klasifikasaun Servisu */
    .id-card-cr80 .id-card-valido {
        position: absolute;
        top: 79.4%;
        left: 10%;
        width: 80%;
        height: 3.8%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-weight: 700;
        font-size: 1.95mm;
        line-height: 1.1;
        color: #0b3c68;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        z-index: 2;
    }

    /* Digital Signature PNG right above "Diretor Recursos Humanos" bar */
    .id-card-cr80 .id-card-director-sign {
        position: absolute;
        top: 83.8%;
        left: 28%;
        width: 44%;
        height: 9.5%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 3;
        pointer-events: none;
    }

    .id-card-cr80 .id-card-director-sign img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        object-position: center bottom;
        display: block;
        mix-blend-mode: multiply;
    }

    /* Diretor Recursos Humanos name below "Diretor Recursos Humanos" inside orange strip */
    .id-card-cr80 .id-card-director-name {
        position: absolute;
        top: 96.7%;
        left: 6%;
        width: 88%;
        height: 3.1%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-weight: 700;
        font-size: 2.05mm;
        line-height: 1.05;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        z-index: 3;
    }

    /* =========================================================================
       LANDSCAPE FRONT (85.6 x 54 mm)
       ========================================================================= */
    .id-card-ls-header {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 27%;
        background: #ee8418;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.2mm 2.6mm;
        box-sizing: border-box;
        z-index: 2;
    }

    .id-card-ls-header-logo {
        width: 9.5mm;
        height: 9.5mm;
        object-fit: contain;
        background: #ffffff;
        border-radius: 50%;
        padding: 0.4mm;
        flex-shrink: 0;
    }

    .id-card-ls-header-logo.is-mi {
        border-radius: 1.2mm;
        background: transparent;
        padding: 0;
    }

    .id-card-ls-header-text {
        flex: 1;
        text-align: center;
        padding: 0 2mm;
        line-height: 1.15;
    }

    .id-card-ls-header-text .t1 {
        font-size: 2.35mm;
        font-weight: 800;
        letter-spacing: 0.1mm;
    }

    .id-card-ls-header-text .t2 {
        font-size: 2.05mm;
        font-weight: 700;
        padding-bottom: 0.6mm;
        border-bottom: 0.28mm solid #ffffff;
        margin-bottom: 0.6mm;
    }

    .id-card-ls-header-text .t3 {
        font-size: 2.45mm;
        font-weight: 800;
    }

    .id-card-cr80.is-landscape .id-card-num-id {
        top: 30%;
        left: 4.5%;
        width: 28%;
        height: 7.5%;
        font-size: 2.6mm;
    }

    .id-card-cr80.is-landscape .id-card-photo-box {
        top: 38.5%;
        left: 8%;
        width: 21%;
        height: auto;
        aspect-ratio: 3 / 4;
        border: 0.35mm solid #0f172a;
    }

    .id-card-cr80.is-landscape .id-card-name {
        top: 29.5%;
        left: 36%;
        width: 59.5%;
        height: 11%;
        justify-content: flex-start;
        text-align: left;
        font-size: 3.0mm;
    }

    .id-card-cr80.is-landscape .id-card-kargo {
        top: 41.5%;
        left: 36%;
        width: 59.5%;
        height: 9.5%;
        background: #ee8418;
        color: #ffffff;
        border-radius: 0.8mm;
        padding: 0 2.2mm;
        justify-content: flex-start;
        text-align: left;
        font-size: 2.4mm;
    }

    .id-card-cr80.is-landscape .id-card-klasifikasaun {
        top: 52.5%;
        left: 36%;
        width: 59.5%;
        height: 7.5%;
        justify-content: flex-start;
        text-align: left;
        font-size: 2.25mm;
    }

    .id-card-cr80.is-landscape .id-card-valido {
        top: 60.2%;
        left: 36%;
        width: 59.5%;
        height: 6.5%;
        justify-content: flex-start;
        text-align: left;
        font-size: 2.05mm;
        color: #0b3c68;
    }

    .id-card-cr80.is-landscape .id-card-director-sign {
        top: 67.5%;
        left: 47%;
        width: 37%;
        height: 16%;
    }

    .id-card-ls-footer {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 14.5%;
        background: #ee8418;
        color: #ffffff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 0.4mm 3mm;
        box-sizing: border-box;
        z-index: 2;
    }

    .id-card-ls-footer .drh-title {
        font-size: 2.15mm;
        font-weight: 800;
        line-height: 1.1;
    }

    .id-card-ls-footer .drh-name {
        font-size: 2.05mm;
        font-weight: 700;
        line-height: 1.1;
        margin-top: 0.4mm;
    }

    /* =========================================================================
       LANDSCAPE BACK (85.6 x 54 mm)
       ========================================================================= */
    .id-card-ls-back {
        position: relative;
        width: 100%;
        height: 100%;
        background: #ffffff;
        box-sizing: border-box;
        overflow: hidden;
    }

    .id-card-ls-back-watermark {
        position: absolute;
        top: 22%;
        left: 50%;
        transform: translateX(-50%);
        width: 30mm;
        height: 30mm;
        object-fit: contain;
        opacity: 0.1;
        pointer-events: none;
        z-index: 1;
    }

    .id-card-ls-back-title {
        position: relative;
        z-index: 2;
        text-align: center;
        color: #ee8418;
        font-weight: 800;
        font-size: 3.4mm;
        padding: 2.2mm 3mm 1.5mm;
        letter-spacing: 0.15mm;
    }

    .id-card-ls-back-bar {
        position: relative;
        z-index: 2;
        width: 100%;
        height: 4.5mm;
        background: #2b2523;
    }

    .id-card-ls-back-terms {
        position: relative;
        z-index: 2;
        padding: 2mm 4.5mm;
        color: #1e2d7d;
        font-size: 2.25mm;
        font-weight: 600;
        line-height: 1.32;
    }

    .id-card-ls-back-terms p {
        margin: 0 0 1mm;
    }

    .id-card-ls-back-footer {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 19%;
        background: #ee8418;
        color: #ffffff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        z-index: 2;
        padding: 0.5mm 3mm;
        box-sizing: border-box;
    }

    .id-card-ls-back-footer .web-row {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 2.5mm;
        font-size: 2.15mm;
        font-weight: 800;
        margin-bottom: 0.6mm;
    }

    .id-card-ls-back-footer .web-row::before,
    .id-card-ls-back-footer .web-row::after {
        content: "";
        flex: 1;
        height: 0.9mm;
        background: #ffffff;
    }

    .id-card-ls-back-footer .addr {
        font-size: 1.95mm;
        font-weight: 700;
        line-height: 1.15;
    }
</style>
