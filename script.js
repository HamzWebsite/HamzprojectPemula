// script.js
document.addEventListener('DOMContentLoaded', function() {
    // Check login status
    checkLoginStatus();
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});

function checkLoginStatus() {
    const token = localStorage.getItem('jpm_token');
    if (token && window.location.pathname.includes('login.html')) {
        window.location.href = 'dashboard.html';
    }
}

// Function untuk generate QR Code
async function generateQRCode(userId) {
    try {
        const response = await fetch('qrcode-generator.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ user_id: userId })
        });
        
        const data = await response.json();
        if (data.success) {
            document.getElementById('qr-image').src = data.qr_code;
            document.getElementById('pairing-code').innerHTML = `
                <strong>Pairing Code:</strong> ${data.pairing_code}
                <br><small>Gunakan kode ini untuk pairing WhatsApp Web</small>
            `;
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

// Function untuk push kontak
async function pushContacts(userId, contacts, message) {
    const response = await fetch('push-contacts.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            user_id: userId,
            contacts: contacts,
            message: message
        })
    });
    
    return await response.json();
}

// Function untuk share link + teks
function shareLink(link, text) {
    const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(text + ' ' + link)}`;
    window.open(whatsappUrl, '_blank');
}