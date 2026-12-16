<style>

    /* Meta Pixel create/update modal: the form wraps header/body/footer, so
       Bootstrap's default modal-dialog-scrollable flex rules do not constrain
       the body by themselves. Keep header/footer visible and scroll only body. */
    #metaPixelFormModal .modal-dialog {
        width: calc(100% - 2rem);
        max-width: 1140px;
        height: calc(100vh - 2rem) !important;
        max-height: calc(100vh - 2rem);
        margin: 1rem auto;
    }

    #metaPixelFormModal .modal-content {
        height: 100% !important;
        max-height: 100%;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    #metaPixelFormModal .modal-content > form,
    #metaPixelFormModal #metaPixelAjaxForm {
        height: 100%;
        min-height: 0;
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
    }

    #metaPixelFormModal .modal-header,
    #metaPixelFormModal .modal-footer {
        flex: 0 0 auto;
    }

    #metaPixelFormModal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        height: 0;
        overflow-y: auto !important;
        overflow-x: hidden;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }

    #metaPixelFormModal .modal-footer {
        position: relative;
        z-index: 5;
        background: #f8f9fa !important;
        box-shadow: 0 -4px 12px rgba(0, 0, 0, .06);
    }

    #metaPixelFormModal .meta-pixel-entry-row:last-child {
        margin-bottom: 0 !important;
    }

    /* Category create/update modal: keep the footer visible while the body scrolls. */
    #categoryFormModal .modal-dialog {
        width: calc(100% - 2rem);
        max-width: 950px;
        height: calc(100vh - 2rem) !important;
        margin: 1rem auto;
    }

    #categoryFormModal .modal-content {
        height: 100% !important;
        max-height: 100%;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    /* #categoryAjaxForm is the direct child of .modal-content. */
    #categoryFormModal .modal-content > form,
    #categoryFormModal #categoryAjaxForm {
        height: 100%;
        min-height: 0;
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
    }

    #categoryFormModal .modal-header,
    #categoryFormModal .modal-footer {
        flex: 0 0 auto;
    }

    #categoryFormModal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }

    #categoryFormModal .modal-footer {
        position: relative;
        z-index: 5;
        background: #f8f9fa !important;
        box-shadow: 0 -4px 12px rgba(0, 0, 0, .06);
    }

    #categoryFormModal .nav-tabs {
        position: sticky;
        top: -1rem;
        z-index: 4;
        background: #ffffff;
        padding-top: .25rem;
    }

    /* Product and nested attribute modals use a fixed viewport frame. */
    #productFormModal .modal-dialog,
    #productAttributeModal .modal-dialog {
        width: calc(100% - 2rem);
        height: calc(100vh - 2rem) !important;
        max-height: calc(100vh - 2rem);
        margin: 1rem auto;
    }

    #productFormModal .modal-dialog {
        max-width: 1040px;
    }

    #productAttributeModal .modal-dialog {
        max-width: 1180px;
    }

    #productFormModal .modal-content,
    #productAttributeModal .modal-content {
        height: 100% !important;
        max-height: 100%;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    #productFormModal .modal-content > form {
        height: 100%;
        min-height: 0;
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
    }

    #productFormModal .modal-header,
    #productFormModal .modal-footer,
    #productAttributeModal .modal-header,
    #productAttributeModal .modal-footer {
        flex: 0 0 auto;
    }

    #productFormModal .modal-body,
    #productAttributeModal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        height: 0;
        max-height: none !important;
        overflow-y: auto !important;
        overflow-x: hidden;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }

    #productFormModal .modal-footer,
    #productAttributeModal .modal-footer {
        position: relative;
        z-index: 5;
        background: #f8f9fa !important;
        box-shadow: 0 -4px 12px rgba(0, 0, 0, .06);
    }

    /* Smaller cards only on the Media index/trash listing. */
    .media-card .media-preview {
        height: 140px;
    }

    .media-card .card-body {
        padding: .75rem !important;
    }

    .media-card .card-footer {
        padding: .5rem !important;
    }

    .media-card .badge {
        font-size: 10px;
    }

    @media (max-width: 767.98px) {

        #metaPixelFormModal .modal-dialog {
            width: calc(100% - 1rem);
            height: calc(100vh - 1rem) !important;
            max-height: calc(100vh - 1rem);
            margin: .5rem auto;
        }

        #metaPixelFormModal .modal-header,
        #metaPixelFormModal .modal-body,
        #metaPixelFormModal .modal-footer {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        #categoryFormModal .modal-dialog,
        #productFormModal .modal-dialog,
        #productAttributeModal .modal-dialog {
            width: calc(100% - 1rem);
            height: calc(100vh - 1rem) !important;
            max-height: calc(100vh - 1rem);
            margin: .5rem auto;
        }

        #categoryFormModal .modal-dialog,
        #productFormModal .modal-dialog,
        #productAttributeModal .modal-dialog {
            height: calc(100dvh - 1rem) !important;
            max-height: calc(100dvh - 1rem);
        }

        #categoryFormModal .modal-header,
        #categoryFormModal .modal-body,
        #categoryFormModal .modal-footer,
        #productFormModal .modal-header,
        #productFormModal .modal-body,
        #productFormModal .modal-footer,
        #productAttributeModal .modal-header,
        #productAttributeModal .modal-body,
        #productAttributeModal .modal-footer {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        #categoryFormModal .nav-tabs {
            overflow-x: auto;
            flex-wrap: nowrap;
            white-space: nowrap;
        }
    }
</style>

<style>
    /* Compact media index cards; no controller or page logic changes. */
    .media-card {
        border-radius: 10px;
    }

    .media-card .media-preview {
        height: 130px !important;
    }

    .media-card .card-body {
        padding: .5rem !important;
    }

    .media-card .card-footer {
        padding: .35rem !important;
    }

    .media-card .card-footer .btn {
        padding: .2rem .45rem;
        font-size: .75rem;
    }

    /* Select2 integration styling for AdminLTE / Bootstrap 4 */
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #ced4da;
        border-radius: .25rem;
        padding: 5px 8px;
        background-color: #fff;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px;
        color: #495057;
        padding-left: 2px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
        right: 8px;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #6c757d;
    }
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
    }
    /* Input-group integration for category filter in index */
    .input-group-sm .select2-container--default .select2-selection--single {
        height: calc(1.8125rem + 2px) !important;
        padding: 1px 6px !important;
        font-size: .875rem !important;
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
    }
    .input-group-sm .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 24px !important;
        font-size: .875rem !important;
    }
    .input-group-sm .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 26px !important;
    }
    .input-group-sm .select2-container {
        flex: 1 1 auto;
        width: 1% !important;
    }
    /* Select2 Dropdown popup */
    .select2-dropdown {
        border: 1px solid #ced4da;
        border-radius: .25rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        z-index: 9999 !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #007bff;
        color: #fff;
    }
    .select2-container--default .select2-results__option[aria-disabled=true] {
        color: #adb5bd !important;
        background-color: #f8f9fa !important;
        cursor: not-allowed !important;
        font-style: italic;
    }
    .select2-results__option i.fa-level-up-alt,
    .select2-selection__rendered i.fa-level-up-alt {
        display: inline-block;
        font-size: 0.85em;
        vertical-align: middle;
        margin-right: 4px;
    }
</style>
