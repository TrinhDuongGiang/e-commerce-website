
@extends('layouts.seller')

@section('title', 'Seller Approval Status')

@section('styles')
<style>
    .approval-preview {
        display: grid;
        gap: 24px;
        filter: blur(2px);
        opacity: .65;
        pointer-events: none;
        user-select: none;
    }

    .preview-heading {
        font-size: 25px;
        font-weight: 700;
        color: #20232d;
    }

    .preview-cards {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .preview-card, .preview-panel {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,.04);
    }

    .preview-card {
        min-height: 125px;
    }

    .preview-card span {
        color: #888;
        font-size: 13px;
    }

    .preview-card strong {
        display: block;
        font-size: 27px;
        margin-top: 12px;
    }

    .preview-panel {
        min-height: 230px;
    }

    .preview-line {
        height: 13px;
        border-radius: 10px;
        background: #edf0f8;
        margin-top: 22px;
    }

    .approval-overlay {
        position: fixed;
        inset: 0;
        z-index: 3000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(20, 24, 35, .28);
        backdrop-filter: blur(9px);
        -webkit-backdrop-filter: blur(9px);
    }

    .approval-modal {
        width: 100%;
        max-width: 510px;
        background: #fff;
        border-radius: 22px;
        padding: 38px;
        text-align: center;
        box-shadow: 0 25px 80px rgba(0,0,0,.2);
    }

    .approval-icon {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 22px;
        font-size: 34px;
        background: #eef2ff;
        color: #718ce5;
    }

    .approval-icon.rejected {
        background: #fff0f0;
        color: #e05252;
    }

    .approval-status-label {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 30px;
        background: #eef2ff;
        color: #526fc8;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 18px;
    }

    .approval-status-label.rejected {
        background: #fff0f0;
        color: #d94343;
    }

    .approval-modal h2 {
        font-size: 23px;
        line-height: 1.4;
        color: #20232d;
        margin-bottom: 14px;
    }

    .approval-modal p {
        color: #737987;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 14px;
    }

    .approval-note {
        background: #f5f7ff;
        border-radius: 12px;
        padding: 14px;
        margin: 20px 0;
        color: #58647f;
        font-size: 13px;
        line-height: 1.6;
    }

    .admin-contact {
        background: #fafafa;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 15px;
        margin: 18px 0;
        text-align: left;
        font-size: 13px;
        color: #555;
    }

    .admin-contact strong {
        display: block;
        color: #252a35;
        margin-bottom: 5px;
    }

    .approval-button {
        display: block;
        width: 100%;
        padding: 13px 18px;
        border: 0;
        border-radius: 11px;
        background: #869eee;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: .2s;
    }

    .approval-button:hover {
        background: #718ce5;
    }

    .approval-button:disabled {
        opacity: .65;
        cursor: wait;
    }

    .signout-button {
        display: inline-block;
        margin-top: 18px;
        padding: 8px 16px;
        color: #777;
        background: transparent;
        border: 0;
        cursor: pointer;
        font-size: 13px;
    }

    .signout-button:hover {
        color: #e05252;
    }

    @media (max-width: 768px) {
        .preview-cards {
            grid-template-columns: 1fr;
        }

        .approval-modal {
            padding: 28px 22px;
        }

        .approval-modal h2 {
            font-size: 20px;
        }
    }
</style>
@endsection

@section('content')
<div class="approval-preview" aria-hidden="true">
    <h2 class="preview-heading">Seller Dashboard</h2>

    <div class="preview-cards">
        <div class="preview-card">
            <span>Total Products</span>
            <strong>--</strong>
        </div>
        <div class="preview-card">
            <span>Total Orders</span>
            <strong>--</strong>
        </div>
        <div class="preview-card">
            <span>Total Revenue</span>
            <strong>--</strong>
        </div>
    </div>

    <div class="preview-panel">
        <h3>Sales Overview</h3>
        <div class="preview-line" style="width: 85%"></div>
        <div class="preview-line" style="width: 65%"></div>
        <div class="preview-line" style="width: 75%"></div>
        <div class="preview-line" style="width: 45%"></div>
    </div>
</div>

<div class="approval-overlay">
    <div class="approval-modal">

        @if ($status === 'rejected')
            <div class="approval-icon rejected">!</div>

            <span class="approval-status-label rejected">
                REQUEST REJECTED
            </span>

            <h2>Your seller request was rejected</h2>

            <p>
                Your request to become a seller has been rejected.
                Please contact the administrator for more details.
            </p>

            <div class="admin-contact">
                <strong>Contact Administrator</strong>

                @if ($admin)
                    <div>{{ $admin->name }}</div>
                    <div>{{ $admin->email }}</div>
                @else
                    <div>Administrator contact information is unavailable.</div>
                @endif
            </div>

            <form method="POST" action="{{ route('seller.join-store') }}"
                  onsubmit="this.querySelector('button').disabled = true;">
                @csrf

                <input type="hidden" name="admin_id"
                       value="{{ $admin?->id ?? auth('seller')->user()->admin_id }}">

                <button type="submit" class="approval-button">
                    Request Approval Again
                </button>
            </form>

        @else
            <div class="approval-icon">⌛</div>

            <span class="approval-status-label">
                PENDING APPROVAL
            </span>

            <h2>Your seller account is awaiting approval</h2>

            <p>
                Your registration was successful. Your request is currently
                being reviewed by the store administrator.
            </p>

            <div class="approval-note">
                You will be able to add and manage products after your request
                is approved.
            </div>
        @endif

        <form method="POST" action="{{ route('seller.logout') }}">
            @csrf
            <button type="submit" class="signout-button">
                Sign Out
            </button>
        </form>

    </div>
</div>
@endsection
