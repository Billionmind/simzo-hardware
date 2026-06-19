<div class="pmx-auth-shell">
    <div class="pmx-auth-card">
        <div class="pmx-auth-form-wrap">
            <div class="pmx-auth-copy">
                <div class="pmx-auth-logo">
                    <img src="{{ asset('simzo-logo.svg') }}" alt="SIMZO HARDWARE logo">
                </div>
                <p class="pmx-auth-eyebrow">Admin login</p>
                <h1 class="pmx-auth-heading">{{ $this->getHeading() }}</h1>
                <p class="pmx-auth-subheading">{{ $this->getSubheading() }}</p>
            </div>

            <div class="pmx-auth-form-body">
                {{ $this->content }}
            </div>
        </div>
    </div>

    <x-filament-actions::modals />

    <style>
        .pmx-auth-shell {
            min-height: calc(100vh - 3rem);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .pmx-auth-card {
            width: 100%;
            max-width: 34rem;
            border-radius: 2rem;
            background: #ffffff;
            padding: 2.25rem;
            box-shadow: 0 32px 90px rgba(15, 23, 42, 0.14);
        }

        .pmx-auth-form-wrap {
            margin: 0 auto;
            max-width: 28rem;
        }

        .pmx-auth-copy {
            margin-bottom: 1.5rem;
        }

        .pmx-auth-logo {
            margin-bottom: 1.2rem;
        }

        .pmx-auth-logo img {
            width: min(100%, 250px);
            height: auto;
        }

        .pmx-auth-eyebrow {
            margin: 0 0 0.75rem;
            color: #c49320;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }

        .pmx-auth-heading {
            margin: 0;
            color: #17365d;
            font-size: clamp(2rem, 3vw, 2.5rem);
            font-weight: 800;
            line-height: 1.05;
        }

        .pmx-auth-subheading {
            margin: 0.85rem 0 0;
            color: #64748b;
            font-size: 1rem;
            line-height: 1.75;
        }

        .pmx-auth-form-body .fi-fo-field-label,
        .pmx-auth-form-body .fi-fo-field-label-content {
            color: #475569;
            font-weight: 700;
        }

        .pmx-auth-form-body .fi-fo-field {
            margin-bottom: 0.7rem;
        }

        .pmx-auth-form-body .fi-input-wrp,
        .pmx-auth-form-body .fi-select-input,
        .pmx-auth-form-body .fi-input {
            border-radius: 1rem;
        }

        .pmx-auth-form-body .fi-input-wrp {
            min-height: 3.9rem;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.03);
        }

        .pmx-auth-form-body .fi-input-wrp:focus-within {
            border-color: #d7a52f;
            box-shadow: 0 0 0 4px rgba(215, 165, 47, 0.12);
        }

        .pmx-auth-form-body .fi-input {
            color: #0f172a;
            font-size: 0.98rem;
        }

        .pmx-auth-form-body .fi-input::placeholder {
            color: #94a3b8;
        }

        .pmx-auth-form-body .fi-sc-actions {
            margin-top: 1.25rem;
        }

        .pmx-auth-form-body .fi-ac-btn-action {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 3.5rem;
            border-radius: 9999px;
            background: linear-gradient(180deg, #efc765 0%, #d7a52f 100%);
            color: #10233f !important;
            box-shadow: 0 18px 36px rgba(215, 165, 47, 0.24);
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .pmx-auth-form-body .fi-ac-btn-action:hover {
            background: linear-gradient(180deg, #e4ba52 0%, #c49320 100%);
            color: #10233f !important;
        }

        .pmx-auth-form-body .fi-ac-btn-action,
        .pmx-auth-form-body .fi-ac-btn-action *,
        .pmx-auth-form-body .fi-ac-btn-action span,
        .pmx-auth-form-body .fi-ac-btn-action .fi-btn-label,
        .pmx-auth-form-body .fi-ac-btn-action svg {
            color: #10233f !important;
            fill: currentColor !important;
            opacity: 1 !important;
        }
    </style>

</div>
