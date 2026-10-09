<?php
$path = "resources/views/components/layout.blade.php";
$content = file_get_contents($path);

// Insert mobile currency display in primary-nav
$search = '<a href="{{ url(\'/\') }}" class="nav-brand" aria-label="Star News Africa - Home">
        <img src="{{ asset(\'images/logo.png\') }}" alt="Star News Africa" class="nav-brand-img">
      </a>';
$replace = $search . '
      <div class="d-flex d-lg-none flex-grow-1 justify-content-center align-items-center text-white px-2" style="font-size: 0.8rem; overflow: hidden; white-space: nowrap;">
         <i class="fa fa-chart-line text-success me-1"></i> <span id="live-currency-mobile" style="transition: opacity 0.4s ease-in-out;">Bara...</span>
      </div>';
$content = str_replace($search, $replace, $content);

// Update Javascript to also update mobile span
$js_search = '        // Initial set
        currencySpan.innerText = pairs[0];
        let idx = 1;
        
        setInterval(() => {
            currencySpan.style.opacity = 0;
            setTimeout(() => {
                currencySpan.innerText = pairs[idx];
                currencySpan.style.opacity = 1;
                idx = (idx + 1) % pairs.length;
            }, 400); 
        }, 3000); // 3 seconds interval
    }';

$js_replace = '        const currencySpanMobile = document.getElementById("live-currency-mobile");
        
        // Initial set
        if(currencySpan) currencySpan.innerText = pairs[0];
        if(currencySpanMobile) currencySpanMobile.innerText = pairs[0];
        let idx = 1;
        
        setInterval(() => {
            if(currencySpan) currencySpan.style.opacity = 0;
            if(currencySpanMobile) currencySpanMobile.style.opacity = 0;
            setTimeout(() => {
                if(currencySpan) {
                    currencySpan.innerText = pairs[idx];
                    currencySpan.style.opacity = 1;
                }
                if(currencySpanMobile) {
                    currencySpanMobile.innerText = pairs[idx];
                    currencySpanMobile.style.opacity = 1;
                }
                idx = (idx + 1) % pairs.length;
            }, 400); 
        }, 3000); // 3 seconds interval
    }';
$content = str_replace($js_search, $js_replace, $content);

file_put_contents($path, $content);
echo "Replaced";
