<x-app-layout>
    <style>
        :root {
            --bg-black: #0b0b0b;
            --card-black: #0f0f0f;
            --muted: #cfcfcf;
            --brand-yellow: #d4a017;
            --brand-yellow-2: #f2c94c;
            --accent-shadow: 0 10px 30px rgba(208,160,20,0.12);
        }

        body {
            background: var(--bg-black);
            color: var(--muted);
        }

        /* Container */
        .plan-wrapper {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1rem;
        }

        /* Card */
        .card.custom-card {
            background: linear-gradient(180deg, var(--card-black), rgba(15,15,15,0.95));
            border: 1px solid rgba(255,255,255,0.05);
            box-shadow: var(--accent-shadow);
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header.custom-header {
            background: linear-gradient(90deg, var(--brand-yellow), var(--brand-yellow-2));
            color: #0b0b0b;
            text-align: center;
            padding: 1.2rem 1rem;
        }

        .title-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
        }

        .icon {
            width: 36px;
            height: 36px;
            color: #0b0b0b;
            animation: pulse 2s infinite ease-in-out;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.08); }
        }

        .card-body {
            padding: 2rem 1.5rem;
        }

        .lead-muted {
            color: #dcd6bf;
            text-align: center;
        }

        /* Input */
        .input-with-icon {
            position: relative;
            margin-bottom: 1.2rem;
        }

        .input-with-icon .field-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--brand-yellow-2);
            width: 20px;
            height: 20px;
            pointer-events: none;
        }

        .input-with-icon input {
            padding-left: 44px;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 8px;
            height: 46px;
            color: var(--muted);
            transition: 0.2s;
        }

        .input-with-icon input:focus {
            outline: none;
            border-color: var(--brand-yellow);
            box-shadow: 0 6px 18px rgba(212,160,23,0.12);
            color: #fff;
        }

        label.form-label {
            color: #ddd6a1;
            font-weight: 600;
            margin-bottom: 0.4rem;
        }

        /* Button */
        .btn-brand {
            background: linear-gradient(90deg, var(--brand-yellow), var(--brand-yellow-2));
            color: #0b0b0b;
            font-weight: 700;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            padding: 0.75rem 1.2rem;
            transition: 0.15s;
        }

        .btn-brand:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(212,160,23,0.18);
        }

        .send-icon {
            width: 18px;
            height: 18px;
        }

        /* Footer note */
        .note {
            color: #bfb684;
            font-size: 0.82rem;
            text-align: center;
            margin-top: 1rem;
        }

        /* Responsive */
        @media (max-width:768px){
            .card-body { padding: 1.5rem 1rem; }
            .icon { width: 28px; height: 28px; }
        }

        @media (max-width:480px){
            .plan-wrapper { padding: 2rem 1rem; }
        }
    </style>

    <div class="container plan-wrapper">
        <div class="col-12 col-md-10 col-lg-6 mx-auto">
            <div class="card custom-card shadow-sm">
                <div class="card-header custom-header">
                    <div class="title-row">
                        <svg class="icon" viewBox="0 0 24 24">
                            <path d="M3 6h18v2H3V6zm0 5h12v2H3v-2zm0 5h18v2H3v-2z"/>
                        </svg>
                        <h3 class="mb-0">Request {{ $plan }} Plan</h3>
                    </div>
                </div>

                <div class="card-body">
                    <p class="lead-muted mb-4">
                        Fill in your details to request the <strong style="color:var(--brand-yellow-2)">{{ $plan }}</strong> plan. Our team will contact you via WhatsApp after approval.
                    </p>

                    <form action="{{ route('plan-request.store') }}" method="POST" novalidate>
                        @csrf
                        <input type="hidden" name="plan" value="{{ $plan }}">

                        <div class="input-with-icon">
                            <label for="name">Full Name</label>
                            <svg class="field-icon" viewBox="0 0 24 24">
                                <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v1h20v-1c0-3.3-6.7-5-10-5z"/>
                            </svg>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter your full name" value="{{ auth()->user()->name ?? '' }}" required>
                        </div>

                        <div class="input-with-icon">
                            <label for="email">Email Address</label>
                            <svg class="field-icon" viewBox="0 0 24 24">
                                <path d="M2 6v12h20V6l-10 6L2 6zm10 4L4 6h16l-8 4z"/>
                            </svg>
                            <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" value="{{ auth()->user()->email ?? '' }}" required>
                        </div>

                        <div class="input-with-icon">
                            <label for="whatsapp">WhatsApp Number</label>
                            <svg class="field-icon" viewBox="0 0 24 24">
                                <path d="M20.5 3.5A11.9 11.9 0 0 0 12 0C5.4 0 .1 4.7 0 11.3c-.1 2 0 3.6.6 5.3L0 24l7.6-2c1.7.9 3.6 1.4 5.9 1.4 6.6 0 11.9-4.7 12-11.3 0-3.1-1.3-6.2-4-8.4zM12 21.6c-1.8 0-3.5-.5-5-1.3L4 20l.7-2.1C4 16.9 3.6 14.9 3.6 12.9 3.6 7 7.7 3 12 3c2.6 0 5 1 6.8 2.8 1.8 1.9 2.9 4.5 2.6 7.3-.3 6.1-5.3 10.5-9.4 10.5z"/>
                            </svg>
                            <input type="text" name="whatsapp" id="whatsapp" class="form-control" placeholder="Enter your WhatsApp number" required>
                        </div>

                        <div class="d-grid mt-3">
                            <button type="submit" class="btn btn-brand btn-lg">
                                <svg class="send-icon" viewBox="0 0 24 24">
                                    <path d="M2 21l21-9L2 3v7l15 2-15 2v7z"/>
                                </svg>
                                <span>Submit Request</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <p class="note">
                By submitting this form, you agree to our <a href="#" style="color:var(--brand-yellow-2); text-decoration:underline;">Terms & Conditions</a>.
            </p>
        </div>
    </div>
</x-app-layout>
