@extends('layouts.seller')

@section('title', 'Product Reviews')

@section('styles')
<style>
    .reviews-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px 20px;
    }

    .reviews-header {
        margin-bottom: 30px;
    }

    .reviews-header h1 {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 10px;
    }

    .reviews-search {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .reviews-search input {
        flex: 1;
        padding: 10px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
    }

    .reviews-search button {
        padding: 10px 20px;
        background: #869EEE;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .reviews-search button:hover,
    .reply-btn:hover {
        background: #718CE5;
    }

    .review-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f1f1f1;
    }

    .review-user-info {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        flex: 1;
    }

    .review-user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #64748b;
        flex-shrink: 0;
    }

    .review-user-details {
        flex: 1;
    }

    .review-user-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 15px;
    }

    .review-user-meta {
        font-size: 13px;
        color: #64748b;
        margin-top: 4px;
    }

    .review-meta {
        display: flex;
        flex-direction: column;
        gap: 8px;
        align-items: flex-end;
    }

    .review-rating {
        display: flex;
        gap: 4px;
        align-items: center;
    }

    .review-star {
        color: #fbbf24;
        font-size: 16px;
    }

    .buyer-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .buyer-badge.verified {
        background: #d1fae5;
        color: #047857;
    }

    .buyer-badge.unverified {
        background: #fee2e2;
        color: #dc2626;
    }

    .product-info {
        background: #f8fafc;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 15px;
        border-left: 4px solid #869EEE;
    }

    .product-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 14px;
    }

    .review-title {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
        font-size: 15px;
    }

    .review-comment {
        color: #475569;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 12px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .reply-section {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
    }

    .reply-exists {
        background: #f0fdf4;
        border-left: 4px solid #16a34a;
    }

    .reply-header {
        font-weight: 600;
        color: #16a34a;
        margin-bottom: 10px;
        font-size: 13px;
    }

    .reply-text {
        color: #475569;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 8px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .reply-by {
        font-size: 12px;
        color: #64748b;
    }

    .toggle-reply-btn {
        background: #f1f5f9;
        color: #718CE5;
        border: 1px solid #e2e8f0;
        padding: 8px 16px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.2s;
    }

    .toggle-reply-btn:hover {
        background: #F2F4FD;
        border-color: #869EEE;
    }

    .reply-form textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
        resize: vertical;
        min-height: 80px;
        margin-bottom: 10px;
    }

    .reply-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    .reply-btn {
        padding: 8px 16px;
        background: #869EEE;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
    }

    .cancel-btn {
        background: #e2e8f0;
        color: #1e293b;
    }

    .cancel-btn:hover {
        background: #cbd5e1;
    }

    .no-reviews {
        text-align: center;
        padding: 60px 20px;
        color: #64748b;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .no-reviews p {
        margin: 0;
    }

    .loading-reviews {
        text-align: center;
        padding: 40px 20px;
        color: #64748b;
    }

    @media (max-width: 768px) {
        .reviews-search {
            flex-direction: column;
        }

        .review-header {
            flex-direction: column;
            gap: 10px;
        }

        .review-meta {
            align-items: flex-start;
        }
    }
</style>
@endsection

@section('content')
<div class="reviews-container">
    <div class="reviews-header">
        <h1>Product Reviews</h1>
        <p style="color: #64748b; margin-top: 5px;">
            View customer feedback and respond to reviews for your products.
        </p>
    </div>

    <div class="reviews-search">
        <input
            type="text"
            id="searchInput"
            placeholder="Search by product name or customer name..."
        >
        <button type="button" onclick="filterReviews()">Search</button>
    </div>

    <div id="reviewsList" style="margin-top: 30px;">
        <div class="loading-reviews">Loading reviews...</div>
    </div>
</div>

<div id="emojiModal" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; padding: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); z-index: 1000; max-width: 400px;">
    <h3 style="margin-bottom: 15px;">Select Emoji</h3>
    <div id="emojiGrid" style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 10px; max-height: 300px; overflow-y: auto;"></div>
    <button type="button" onclick="closeEmojiModal()" style="margin-top: 15px; width: 100%; padding: 10px; background: #e2e8f0; border: none; border-radius: 6px; cursor: pointer;">Close</button>
</div>

<div id="emojiOverlay" onclick="closeEmojiModal()" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.3); z-index: 999;"></div>
@endsection

@section('scripts')
<script>
    const emojis = [
        '😀', '😂', '😍', '🤔', '👍', '👏', '✨', '🎉', '❤️', '🔥',
        '💯', '🎊', '👌', '😊', '😌', '😃', '😄', '😁', '🤩', '😇',
        '🤑', '😎', '🥳', '😋', '😘', '😚', '😗', '🤗', '🤭', '🤫',
        '🤥', '😔', '🤐', '🤨', '😐', '😑', '😶', '😏', '😒', '🙄', '😬'
    ];

    let currentReplyTextarea = null;

    document.addEventListener('DOMContentLoaded', function () {
        loadReviews();
        loadEmojis();

        document.getElementById('searchInput').addEventListener('input', filterReviews);
    });

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function loadEmojis() {
        const emojiGrid = document.getElementById('emojiGrid');
        emojiGrid.innerHTML = '';

        emojis.forEach(emoji => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = emoji;
            button.style.cssText = 'padding: 10px; font-size: 24px; border: 1px solid #e2e8f0; border-radius: 6px; cursor: pointer; background: white;';
            button.onclick = () => insertEmoji(emoji);
            emojiGrid.appendChild(button);
        });
    }

    function insertEmoji(emoji) {
        if (currentReplyTextarea) {
            const start = currentReplyTextarea.selectionStart;
            const end = currentReplyTextarea.selectionEnd;
            const text = currentReplyTextarea.value;

            currentReplyTextarea.value =
                text.substring(0, start) + emoji + text.substring(end);

            currentReplyTextarea.focus();
        }

        closeEmojiModal();
    }

    function openEmojiModal(textarea) {
        currentReplyTextarea = textarea;
        document.getElementById('emojiModal').style.display = 'block';
        document.getElementById('emojiOverlay').style.display = 'block';
    }

    function closeEmojiModal() {
        document.getElementById('emojiModal').style.display = 'none';
        document.getElementById('emojiOverlay').style.display = 'none';
        currentReplyTextarea = null;
    }

    async function loadReviews() {
        const reviewsList = document.getElementById('reviewsList');

        try {
            const response = await fetch('{{ route("seller.reviews.all") }}', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error: ${response.status}`);
            }

            const data = await response.json();
            displayReviews(data.reviews || []);
        } catch (error) {
            console.error('Error loading reviews:', error);
            reviewsList.innerHTML = `
                <div class="no-reviews">
                    <p>Unable to load reviews. Please refresh the page and try again.</p>
                </div>
            `;
        }
    }

    function displayReviews(reviews) {
        const reviewsList = document.getElementById('reviewsList');

        if (!reviews || reviews.length === 0) {
            reviewsList.innerHTML = `
                <div class="no-reviews">
                    <p>No reviews for your products yet.</p>
                </div>
            `;
            return;
        }

        reviewsList.innerHTML = reviews.map(review => {
            const userName = escapeHtml(review.user?.name || 'Customer');
            const userEmail = escapeHtml(review.user?.email || '');
            const productName = escapeHtml(review.product?.name || 'Unknown product');
            const title = escapeHtml(review.title || '');
            const comment = escapeHtml(review.comment || 'No comment');
            const rating = Math.min(5, Math.max(0, Number(review.rating) || 0));

            const starsHtml = Array.from({ length: 5 }, (_, index) =>
                `<span class="review-star" style="color: ${index < rating ? '#fbbf24' : '#cbd5e1'};">★</span>`
            ).join('');

            const reviewDate = review.created_at
                ? new Date(review.created_at).toLocaleDateString()
                : '';

            const hasReply = Boolean(review.reply);
            const reply = escapeHtml(review.reply || '');
            const repliedBy = escapeHtml(review.replied_by_user?.name || 'Store representative');
            const repliedAt = review.replied_at
                ? new Date(review.replied_at).toLocaleDateString()
                : '';

            return `
                <div class="review-card">
                    <div class="review-header">
                        <div class="review-user-info">
                            <div class="review-user-avatar">
                                ${escapeHtml(userName.charAt(0).toUpperCase())}
                            </div>

                            <div class="review-user-details">
                                <div class="review-user-name">${userName}</div>
                                <div class="review-user-meta">
                                    Email: ${userEmail}<br>
                                    Reviewed: ${reviewDate}
                                </div>
                            </div>
                        </div>

                        <div class="review-meta">
                            <div class="review-rating">${starsHtml}</div>
                            <span class="buyer-badge ${review.has_purchased ? 'verified' : 'unverified'}">
                                ${review.has_purchased ? '✓ Verified Buyer' : '✗ Not a Buyer'}
                            </span>
                        </div>
                    </div>

                    <div class="product-info">
                        <div class="product-name">
                            Product: <strong>${productName}</strong>
                        </div>
                    </div>

                    ${title ? `<div class="review-title">${title}</div>` : ''}

                    <div class="review-comment">${comment}</div>

                    <div class="reply-section ${hasReply ? 'reply-exists' : ''}">
                        ${hasReply ? `
                            <div class="reply-header">✓ Reply</div>
                            <div class="reply-text">${reply}</div>
                            <div class="reply-by">
                                Replied by ${repliedBy}${repliedAt ? ` • ${repliedAt}` : ''}
                            </div>
                        ` : `
                            <button
                                type="button"
                                class="toggle-reply-btn"
                                onclick="toggleReplyForm(${Number(review.id)})"
                            >
                                Add Reply
                            </button>

                            <div id="reply-form-${Number(review.id)}" style="display: none; margin-top: 12px;">
                                <textarea
                                    id="reply-textarea-${Number(review.id)}"
                                    placeholder="Write your reply..."
                                    maxlength="1000"
                                ></textarea>

                                <div style="display: flex; gap: 8px; justify-content: space-between;">
                                    <button
                                        type="button"
                                        onclick="openEmojiModal(document.getElementById('reply-textarea-${Number(review.id)}'))"
                                        style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 16px;"
                                    >😊</button>

                                    <div class="reply-actions">
                                        <button
                                            type="button"
                                            class="reply-btn cancel-btn"
                                            onclick="toggleReplyForm(${Number(review.id)})"
                                        >Cancel</button>

                                        <button
                                            type="button"
                                            class="reply-btn"
                                            onclick="submitReply(${Number(review.id)})"
                                        >Post Reply</button>
                                    </div>
                                </div>
                            </div>
                        `}
                    </div>
                </div>
            `;
        }).join('');
    }

    function toggleReplyForm(reviewId) {
        const form = document.getElementById(`reply-form-${reviewId}`);

        if (!form) return;

        if (form.style.display === 'none') {
            form.style.display = 'block';
            form.querySelector('textarea').focus();
        } else {
            form.style.display = 'none';
        }
    }

    async function submitReply(reviewId) {
        const textarea = document.getElementById(`reply-textarea-${reviewId}`);
        const reply = textarea.value.trim();

        if (!reply) {
            alert('Please enter a reply.');
            return;
        }

        if (reply.length > 1000) {
            alert('Reply must be 1000 characters or less.');
            return;
        }

        try {
            const response = await fetch(`{{ url('/review') }}/${reviewId}/reply`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ reply })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Failed to post reply.');
            }

            if (data.success) {
                alert('Reply posted successfully!');
                await loadReviews();
            } else {
                alert(data.message || 'Failed to post reply.');
            }
        } catch (error) {
            console.error('Error submitting reply:', error);
            alert(error.message || 'Error submitting reply.');
        }
    }

    function filterReviews() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const reviewCards = document.querySelectorAll('.review-card');

        reviewCards.forEach(card => {
            const text = card.textContent.toLowerCase();
            card.style.display = text.includes(searchTerm) ? 'block' : 'none';
        });
    }
</script>
@endsection
