document.addEventListener('DOMContentLoaded', function(){
    const form = document.getElementById('emailSectionForm');
    const msg  = document.getElementById('emailSectionMsg');
    if(!form) return;
  
    form.addEventListener('submit', function(e){
      e.preventDefault();
  
      const email = form.querySelector('input[name="email"]').value.trim();
      const nonce = form.querySelector('input[name="email_section_nonce"]').value;
  
      msg.textContent = '';
      msg.className = 'email-section__message';
  
      fetch(window.emailSection.ajaxUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: new URLSearchParams({
          action: 'email_section_subscribe',
          email: email,
          _wpnonce: nonce
        })
      })
      .then(r => r.json())
      .then(data => {
        if(data.success){
          form.reset();
          msg.textContent = 'Thanks!';
          msg.classList.add('is-success');
        } else {
          msg.textContent = data.data || 'Something went wrong.';
          msg.classList.add('is-error');
        }
      })
      .catch(() => {
        msg.textContent = 'Network error. Please try again.';
        msg.classList.add('is-error');
      });
    });
  });
  