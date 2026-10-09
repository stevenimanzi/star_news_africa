<?php
$layoutPath = "resources/views/components/layout.blade.php";
if (file_exists($layoutPath)) {
    $content = file_get_contents($layoutPath);
    
    // 1. Update the span
    $pattern = '/<span class="d-none d-md-flex align-items-center" title="Ivunjisha"><i class="fa fa-chart-line text-success me-2"><\/i> USD 1 = 1,350 RWF<\/span>/';
    $replacement = '<span class="d-none d-md-flex align-items-center" title="Ivunjisha" style="min-width: 140px;"><i class="fa fa-chart-line text-success me-2"></i> <span id="live-currency-display" style="transition: opacity 0.4s ease-in-out;">Bara...</span></span>';
    $content = preg_replace($pattern, $replacement, $content);
    
    // 2. Add the javascript logic at the end before </body>
    $js = '
<script>
document.addEventListener("DOMContentLoaded", function() {
    const currencySpan = document.getElementById("live-currency-display");
    if (!currencySpan) return;

    const cacheKey = "sn_currency_rates_v2";
    const cachedData = localStorage.getItem(cacheKey);
    const cacheTime = localStorage.getItem(cacheKey + "_time");
    const now = new Date().getTime();
    
    function startTicker(rates) {
        // Based on 1 USD
        const rwf = rates.RWF;
        const kes = rates.KES;
        const ugx = rates.UGX;
        const eur = rates.EUR;
        const gbp = rates.GBP;
        
        // Formatting numbers nicely
        const formatNumber = (num) => new Intl.NumberFormat("en-US", { maximumFractionDigits: 2 }).format(num);

        const pairs = [
            `1 USD = ${formatNumber(rwf)} RWF`,
            `1 EUR = ${formatNumber(rwf / eur)} RWF`,
            `1 GBP = ${formatNumber(rwf / gbp)} RWF`,
            `1,000 RWF = ${formatNumber(1000 / rwf)} USD`,
            `1,000 RWF = ${formatNumber((1000 / rwf) * kes)} KES`,
            `1,000 RWF = ${formatNumber((1000 / rwf) * ugx)} UGX`
        ];
        
        // Initial set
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
    }

    // Cache for 2 hours (7200000 ms) to avoid API limits
    if (cachedData && cacheTime && (now - cacheTime < 7200000)) {
        startTicker(JSON.parse(cachedData));
    } else {
        // Fetch real-time exchange rates (Free Open Exchange API)
        fetch("https://open.er-api.com/v6/latest/USD")
            .then(res => res.json())
            .then(data => {
                if(data && data.rates && data.rates.RWF) {
                    localStorage.setItem(cacheKey, JSON.stringify(data.rates));
                    localStorage.setItem(cacheKey + "_time", now);
                    startTicker(data.rates);
                } else {
                    currencySpan.innerText = "1 USD = 1,350 RWF"; // fallback
                }
            })
            .catch(err => {
                console.error("Exchange rate error:", err);
                currencySpan.innerText = "1 USD = 1,350 RWF"; // fallback
            });
    }
});
</script>
</body>';

    $content = str_replace('</body>', $js, $content);
    file_put_contents($layoutPath, $content);
}
echo "Replaced";
