// LinkShort - dashboard interactions: copy, delete, QR codes, live stats.

// Show a small toast message at the bottom of the page.
function showToast(message) {
  const toast = document.getElementById('copyToast');
  toast.textContent = message;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 2000);
}

// Copy a short link to the clipboard.
function copyText(text, message) {
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(text)
      .then(() => showToast(message || 'Copied to clipboard'))
      .catch(() => fallbackCopy(text, message));
  } else {
    fallbackCopy(text, message);
  }
}

function fallbackCopy(text, message) {
  const temp = document.createElement('textarea');
  temp.value = text;
  document.body.appendChild(temp);
  temp.select();
  try {
    document.execCommand('copy');
    showToast(message || 'Copied to clipboard');
  } catch (e) {
    showToast('Copy failed, please copy manually');
  }
  document.body.removeChild(temp);
}

// Refresh the stat cards from stats.php.
function refreshStats() {
  fetch('stats.php')
    .then((res) => res.json())
    .then((data) => {
      document.getElementById('statLinks').textContent = data.total_links;
      document.getElementById('statClicks').textContent = Number(data.total_clicks).toLocaleString();
      document.getElementById('statAliases').textContent = data.custom_aliases;
      document.getElementById('statToday').textContent = data.clicks_today;
    })
    .catch(() => {
      // Stats already rendered server side, keep them.
    });
}

document.addEventListener('DOMContentLoaded', () => {
  // Copy buttons anywhere on the page.
  document.querySelectorAll('.copy-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      copyText(btn.dataset.copy, 'Short link copied');
    });
  });

  // Delete buttons: confirm, then post to delete_link.php and remove the row.
  document.querySelectorAll('.delete-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const title = btn.dataset.title || 'this link';
      if (!confirm('Delete "' + title + '"? This cannot be undone.')) {
        return;
      }
      const form = new FormData();
      form.append('id', btn.dataset.id);
      fetch('delete_link.php', { method: 'POST', body: form })
        .then(() => {
          const row = btn.closest('tr');
          if (row) row.remove();
          showToast('Link deleted');
          refreshStats();
        })
        .catch(() => showToast('Delete failed, please try again'));
    });
  });

  // QR buttons: render a real QR code in the modal.
  const qrModalEl = document.getElementById('qrModal');
  const qrModal = new bootstrap.Modal(qrModalEl);
  let qr = null;
  document.querySelectorAll('.qr-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.getElementById('qrTitle').textContent = 'QR Code - ' + btn.dataset.title;
      document.getElementById('qrUrl').textContent = btn.dataset.qr;
      const box = document.getElementById('qrCode');
      box.innerHTML = '';
      qr = new QRCode(box, {
        text: btn.dataset.qr,
        width: 180,
        height: 180,
        colorDark: '#0b1220',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.M
      });
      qrModal.show();
    });
  });

  // Shorten form: basic client side check before posting.
  const form = document.getElementById('shortenForm');
  if (form) {
    form.addEventListener('submit', (event) => {
      const url = document.getElementById('longUrl').value.trim();
      if (!/^https?:\/\/.+/.test(url)) {
        event.preventDefault();
        showToast('Enter a valid URL starting with http:// or https://');
      }
    });
  }

  refreshStats();
});
