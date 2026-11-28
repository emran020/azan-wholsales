<div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="productDetailsLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-header-content">
                    <div class="modal-header-badge">
                        <i class="fa fa-cube"></i>
                    </div>
                    <div>
                        <h4 class="modal-title" id="productDetailsLabel">Product Details</h4>
                        <p class="modal-subtitle">Product information, warehouse stock and pricing</p>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    <span class="sr-only">Close</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="product_details_loading" style="text-align:center; padding:30px; display:none;">
                    <i class="fa fa-spinner fa-pulse fa-2x"></i>
                    <p>Loading product details...</p>
                </div>
                <span id="details_content"></span>
            </div>
            <div class="modal-footer" id="productDetailsFooter"></div>
        </div>
    </div>
</div>

<style>
    /* Product Details modal — mirrors the Finalize Sale (#paymentModal) glass design */
    #modalDetails {
        z-index: 1050;
        overflow-y: auto !important;
    }

    #modalDetails .modal-dialog {
        max-width: 780px;
        width: 92%;
        margin: 28px auto;
        opacity: 0;
        transform: translate3d(0, 20px, 0) scale(0.97);
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.22s ease;
        will-change: transform, opacity;
    }

    #modalDetails.modal.fade.in .modal-dialog {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
    }

    @media (min-width: 992px) {
        #modalDetails .modal-dialog {
            width: 760px;
        }
    }

    #modalDetails .modal-content {
        background: rgba(255, 255, 255, 0.84) !important;
        backdrop-filter: blur(30px) saturate(195%) !important;
        -webkit-backdrop-filter: blur(30px) saturate(195%) !important;
        border: 1px solid rgba(255, 255, 255, 0.88) !important;
        border-radius: 22px !important;
        box-shadow:
            0 25px 65px -15px rgba(15, 23, 42, 0.38),
            0 0 0 1px rgba(255, 255, 255, 0.65) inset,
            0 1px 3px 0 rgba(0, 0, 0, 0.05) !important;
        overflow: hidden;
        position: relative;
    }

    #modalDetails .modal-content::before {
        content: "";
        position: absolute;
        top: -90px;
        right: -90px;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.22) 0%, rgba(217, 70, 239, 0.12) 40%, transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    #modalDetails .modal-content::after {
        content: "";
        position: absolute;
        bottom: -70px;
        left: -70px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.18) 0%, rgba(59, 130, 246, 0.1) 45%, transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    #modalDetails .modal-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 16px 24px !important;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.7) 0%, rgba(241, 245, 249, 0.55) 100%) !important;
        border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
        position: relative;
        z-index: 1;
    }

    #modalDetails .modal-header-content {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    #modalDetails .modal-header-badge {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #d946ef 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 19px;
        box-shadow: 0 6px 16px -2px rgba(79, 70, 229, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.4);
        flex-shrink: 0;
    }

    #modalDetails .modal-title {
        font-family: inherit;
        font-size: 19px !important;
        font-weight: 700 !important;
        color: #0f172a !important;
        letter-spacing: -0.02em;
        margin: 0 !important;
        line-height: 1.25 !important;
    }

    #modalDetails .modal-subtitle {
        font-size: 12.5px;
        color: #64748b;
        margin: 2px 0 0 0;
        font-weight: 500;
    }

    #modalDetails .modal-header .close {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(241, 245, 249, 0.85) !important;
        border: 1px solid rgba(203, 213, 225, 0.8) !important;
        color: #475569 !important;
        opacity: 0.85;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        line-height: 1;
        padding: 0;
        margin: 0 !important;
        float: none !important;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
    }

    #modalDetails .modal-header .close:hover {
        background: rgba(239, 68, 68, 0.12) !important;
        border-color: rgba(239, 68, 68, 0.3) !important;
        color: #ef4444 !important;
        opacity: 1;
        transform: rotate(90deg) scale(1.05);
    }

    #modalDetails .modal-body {
        padding: 20px 24px !important;
        position: relative;
        z-index: 1;
        max-height: calc(88vh - 200px);
        overflow-y: auto;
    }

    #modalDetails .modal-body::-webkit-scrollbar {
        width: 6px;
    }

    #modalDetails .modal-body::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.5);
        border-radius: 8px;
    }

    #modalDetails .modal-footer {
        padding: 14px 24px 18px 24px !important;
        background: linear-gradient(180deg, rgba(248, 250, 252, 0.5) 0%, rgba(241, 245, 249, 0.8) 100%) !important;
        border-top: 1px solid rgba(226, 232, 240, 0.8) !important;
        position: relative;
        z-index: 1;
    }

    #modalDetails .modal-footer:empty {
        display: none;
    }

    /* Footer action buttons */
    #modalDetails .pd-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        width: 100%;
    }

    #modalDetails .pd-actions .pd-delete-form {
        display: none;
    }

    #modalDetails .pd-action-btn {
        flex: 1 1 0;
        min-width: 120px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid transparent;
        font-size: 13px;
        font-weight: 700;
        color: #ffffff;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 4px 12px -3px rgba(15, 23, 42, 0.25), inset 0 1px 1px rgba(255, 255, 255, 0.3);
    }

    #modalDetails .pd-action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px -3px rgba(15, 23, 42, 0.3), inset 0 1px 1px rgba(255, 255, 255, 0.35);
        color: #ffffff;
    }

    #modalDetails .pd-action-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
    }

    #modalDetails .pd-action-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    #modalDetails .pd-action-neutral {
        background: linear-gradient(135deg, #64748b 0%, #475569 100%);
    }

    #modalDetails .pd-action-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    #modalDetails .pd-action-info {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
    }

    #modalDetails .pd-action-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    @media (max-width: 768px) {
        #modalDetails .pd-action-btn {
            flex: 1 1 calc(50% - 4px);
            min-width: 0;
        }
    }

    @media (max-width: 1024px) {
        #modalDetails .modal-dialog {
            width: 90%;
            margin: 20px auto;
        }
        #modalDetails .modal-body {
            max-height: calc(88vh - 210px);
        }
    }

    @media (max-width: 768px) {
        #modalDetails .modal-dialog {
            width: 95%;
            margin: 12px auto;
        }
        #modalDetails .modal-header {
            padding: 12px 16px !important;
        }
        #modalDetails .modal-body {
            padding: 14px 16px !important;
            max-height: calc(85vh - 190px);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #modalDetails .modal-dialog {
            transition: none;
        }
    }
</style>
