navbar = document.querySelector('.header .flex .navbar');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
   profile.classList.remove('active');
}

profile = document.querySelector('.header .flex .profile');

document.querySelector('#user-btn').onclick = () =>{
   profile.classList.toggle('active');
   navbar.classList.remove('active');
}

window.onscroll = () =>{
   navbar.classList.remove('active');
   profile.classList.remove('active');
}

// function loader(){
//    document.querySelector('.loader').style.display = 'none';
// }

// function fadeOut(){
//    setInterval(loader, 2000);
// }

// window.onload = fadeOut;

document.querySelectorAll('input[type="number"]').forEach(numberInput => {
   numberInput.oninput = () =>{
      if(numberInput.value.length > numberInput.maxLength) numberInput.value = numberInput.value.slice(0, numberInput.maxLength);
   };
});

// --- Autocomplete for search bar ---
document.addEventListener('DOMContentLoaded', function() {
  var searchInput = document.querySelector('.search-form input[name="search_box"]');
  var searchForm = document.querySelector('.search-form form');
  if (!searchInput) return;
  var acDropdown = document.createElement('div');
  acDropdown.style.position = 'absolute';
  acDropdown.style.background = '#fff';
  acDropdown.style.border = '1px solid #ccc';
  acDropdown.style.zIndex = 1000;
  acDropdown.style.width = searchInput.offsetWidth + 'px';
  acDropdown.style.display = 'none';
  acDropdown.className = 'autocomplete-dropdown';
  searchInput.parentNode.style.position = 'relative';
  searchInput.parentNode.appendChild(acDropdown);

  function positionDropdown() {
    acDropdown.style.left = searchInput.offsetLeft + 'px';
    acDropdown.style.top = (searchInput.offsetTop + searchInput.offsetHeight) + 'px';
    acDropdown.style.width = searchInput.offsetWidth + 'px';
  }

  searchInput.addEventListener('input', function() {
    var q = searchInput.value.trim();
    if (q.length < 1) {
      acDropdown.style.display = 'none';
      return;
    }
    fetch('search.php?ajax_autocomplete=1&q=' + encodeURIComponent(q))
      .then(r => r.json())
      .then(data => {
        acDropdown.innerHTML = '';
        if (data.length === 0) {
          acDropdown.style.display = 'none';
          return;
        }
        data.forEach(function(suggestion) {
          var item = document.createElement('div');
          item.style.display = 'flex';
          item.style.justifyContent = 'space-between';
          item.style.alignItems = 'center';
          item.style.padding = '0.5em 1em';
          item.style.cursor = 'pointer';
          var label = document.createElement('span');
          label.textContent = suggestion.value;
          var type = document.createElement('span');
          type.textContent = suggestion.type === 'category' ? 'Category' : 'Product';
          type.style.fontSize = '0.85em';
          type.style.color = '#888';
          type.style.marginLeft = '1em';
          item.appendChild(label);
          item.appendChild(type);
          item.addEventListener('mousedown', function(e) {
            e.preventDefault();
            searchInput.value = suggestion.value;
            acDropdown.style.display = 'none';
            if (suggestion.type === 'category' && searchForm) {
              searchForm.submit();
            }
          });
          acDropdown.appendChild(item);
        });
        positionDropdown();
        acDropdown.style.display = 'block';
      });
  });
  window.addEventListener('resize', positionDropdown);
  searchInput.addEventListener('focus', positionDropdown);
  document.addEventListener('click', function(e) {
    if (!acDropdown.contains(e.target) && e.target !== searchInput) {
      acDropdown.style.display = 'none';
    }
  });
});

