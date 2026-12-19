(function () {
  'use strict';
  const MATERIALS = ['blend', 'premium', 'mix'];
  const ENGINE = window.GLSCEngine;
  if (!ENGINE) return;

  function numberValue(element) {
    if (!element || element.value.trim() === '') return NaN;
    return Number(element.value);
  }
  function formatNumber(value, maximumFractionDigits) {
    return new Intl.NumberFormat('en-US', { maximumFractionDigits: maximumFractionDigits, minimumFractionDigits: maximumFractionDigits }).format(value);
  }
  function safeNumber(value) {
    return Number.isFinite(Number(value)) && value !== '' ? Number(value) : null;
  }
  function setText(element, value) {
    if (element) element.textContent = value;
  }

  document.querySelectorAll('.glsc').forEach((root) => {
    let config;
    try { config = JSON.parse(root.getAttribute('data-glsc-config') || '{}'); } catch (error) { return; }
    const $ = (selector) => root.querySelector(selector);
    const cards = Array.from(root.querySelectorAll('.glsc__material'));
    const marketSelect = $('.glsc__market');
    const unitRadios = Array.from(root.querySelectorAll('.glsc__unit'));
    const lengthInput = $('.glsc__length');
    const widthInput = $('.glsc__width');
    const depthInput = $('.glsc__depth');
    const bedsInput = $('.glsc__beds');
    const settlingSelect = $('.glsc__settling');
    const bagSelect = $('.glsc__bag-size');
    const copyButton = $('.glsc__copy');
    let marketCode = config.default_market || 'us';
    let units = config.default_units || 'ft';

    function market() { return config.markets && config.markets[marketCode] ? config.markets[marketCode] : {}; }
    function isMetric() { return units === 'm' || units === 'cm'; }
    function currency(value) {
      return new Intl.NumberFormat('en-US', { style: 'currency', currency: market().currency || 'USD', maximumFractionDigits: 2 }).format(value);
    }
    function setUnit(next) {
      const feetFactors = ENGINE.constants.FEET_PER_UNIT;
      const oldFactor = feetFactors[units];
      const newFactor = feetFactors[next];
      if (!oldFactor || !newFactor) return;
      [lengthInput, widthInput, depthInput].forEach((field) => {
        const current = numberValue(field);
        if (Number.isFinite(current)) field.value = String(Number((current * oldFactor / newFactor).toPrecision(7)));
      });
      units = next;
      unitRadios.forEach((radio) => { radio.checked = radio.value === units; });
      calculate();
    }
    function fillBagSizes(preferred) {
      const sizes = Array.isArray(market().bag_sizes) ? market().bag_sizes.filter((size) => Number.isFinite(Number(size)) && Number(size) > 0) : [];
      const usable = sizes.length ? sizes : [marketCode === 'uk' ? 40 : 1.5];
      const unitLabel = marketCode === 'uk' ? 'L' : 'cu ft';
      $('.glsc__bag-size-label').textContent = 'Bag size (' + unitLabel + ')';
      while (bagSelect.firstChild) bagSelect.removeChild(bagSelect.firstChild);
      usable.forEach((size) => {
        const option = document.createElement('option');
        option.value = String(size);
        option.textContent = formatNumber(Number(size), Number(size) % 1 ? 2 : 0) + ' ' + unitLabel;
        bagSelect.appendChild(option);
      });
      if (preferred !== undefined && usable.some((size) => Number(size) === Number(preferred))) bagSelect.value = String(preferred);
      else bagSelect.value = String(usable[0]);
    }
    function applyMarketPrices() {
      MATERIALS.forEach((key) => {
        const source = market().prices && market().prices[key] ? market().prices[key] : {};
        const card = root.querySelector('[data-material="' + key + '"]');
        card.querySelector('.glsc__price-bag').value = source.bag === '' || source.bag == null ? '' : String(source.bag);
        card.querySelector('.glsc__price-bulk').value = source.bulk === '' || source.bulk == null ? '' : String(source.bulk);
      });
      root.querySelectorAll('.glsc__bulk-label').forEach((label) => {
        label.firstChild.textContent = marketCode === 'uk' ? 'Price per m³' : 'Price per cu yd';
      });
    }
    function priceNote() {
      const info = market();
      if (info.verified && info.checked_date && info.source) {
        const date = new Date(info.checked_date + 'T00:00:00Z');
        if (!Number.isNaN(date.getTime())) {
          const monthYear = new Intl.DateTimeFormat('en-US', { month: 'long', year: 'numeric', timeZone: 'UTC' }).format(date);
          return 'Prices checked ' + monthYear + ' · ' + info.source + '.';
        }
      }
      return 'Sample prices — no verified prices are configured. Enter local prices to compare. Bag sizes are examples until confirmed.';
    }
    function formatWeight(pounds) {
      if (pounds === null) return '—';
      if (marketCode === 'us') return 'Approx. ' + formatNumber(pounds, 0) + ' lb';
      return 'Approx. ' + formatNumber(pounds * 0.45359237, 0) + ' kg';
    }
    function readHash() {
      const params = new URLSearchParams(window.location.hash.slice(1));
      if (!params.has('l') || !params.has('w') || !params.has('d')) return null;
      return params;
    }
    function restoreHash() {
      const params = readHash();
      if (!params) return;
      const sharedMarket = params.get('m');
      if (['us', 'ca', 'uk'].includes(sharedMarket)) marketCode = sharedMarket;
      const sharedUnit = params.get('u');
      if (Object.prototype.hasOwnProperty.call(ENGINE.constants.FEET_PER_UNIT, sharedUnit)) units = sharedUnit;
      marketSelect.value = marketCode;
      unitRadios.forEach((radio) => { radio.checked = radio.value === units; });
      fillBagSizes(params.get('b'));
      applyMarketPrices();
      [['l', lengthInput], ['w', widthInput], ['d', depthInput], ['n', bedsInput]].forEach(([key, field]) => {
        const value = safeNumber(params.get(key));
        if (value !== null && value > 0) field.value = String(value);
      });
      const settling = params.get('s');
      if (['0', '10', '15'].includes(settling)) settlingSelect.value = settling;
      const mix = params.get('x');
      if (['peat', 'peat-free'].includes(mix)) $('.glsc__mix-type').value = mix;
      MATERIALS.forEach((key) => {
        const bagPrice = params.get('pb_' + key);
        const bulkPrice = params.get('pv_' + key);
        if (bagPrice !== null) root.querySelector('[data-material="' + key + '"] .glsc__price-bag').value = bagPrice;
        if (bulkPrice !== null) root.querySelector('[data-material="' + key + '"] .glsc__price-bulk').value = bulkPrice;
      });
    }
    function writeHash() {
      const params = new URLSearchParams();
      params.set('m', marketCode); params.set('u', units);
      params.set('l', lengthInput.value); params.set('w', widthInput.value); params.set('d', depthInput.value);
      params.set('n', bedsInput.value); params.set('s', settlingSelect.value); params.set('b', bagSelect.value);
      params.set('x', $('.glsc__mix-type').value);
      MATERIALS.forEach((key) => {
        const card = root.querySelector('[data-material="' + key + '"]');
        params.set('pb_' + key, card.querySelector('.glsc__price-bag').value);
        params.set('pv_' + key, card.querySelector('.glsc__price-bulk').value);
      });
      const url = window.location.pathname + window.location.search + '#' + params.toString();
      window.history.replaceState(null, '', url);
    }
    function clearResult() {
      setText($('.glsc__volume-main'), '—'); setText($('.glsc__volume-secondary'), '—'); setText($('.glsc__weight'), '—');
      setText($('.glsc__status'), 'Enter a positive length, width, depth, and number of beds.');
      $('.glsc__alert--premium').hidden = true; $('.glsc__alert--bulk').hidden = true;
      cards.forEach((card) => {
        setText(card.querySelector('.glsc__weight-material'), '—');
        setText(card.querySelector('.glsc__bag-count'), '—'); setText(card.querySelector('.glsc__bulk-volume'), '—');
        setText(card.querySelector('.glsc__cost-bag'), '—'); setText(card.querySelector('.glsc__cost-bulk'), '—');
        card.classList.remove('glsc__material--best'); card.querySelector('.glsc__cheapest').hidden = true;
        card.querySelectorAll('.glsc__option').forEach((item) => item.classList.remove('glsc__option--best'));
      });
      setText($('.glsc__part--compost'), '—'); setText($('.glsc__part--base'), '—'); setText($('.glsc__part--aerator'), '—');
    }
    function calculate() {
      const result = ENGINE.calculateVolume({ length: numberValue(lengthInput), width: numberValue(widthInput), depth: numberValue(depthInput), beds: numberValue(bedsInput), settling: Number(settlingSelect.value), units });
      setText($('.glsc__status'), '');
      if (!result.valid) { clearResult(); return; }
      if (isMetric()) {
        setText($('.glsc__volume-main'), formatNumber(result.liters, 0) + ' L · ' + formatNumber(result.cubicMeters, 2) + ' m³');
        setText($('.glsc__volume-secondary'), formatNumber(result.volumeCuFt, 1) + ' cu ft · ' + formatNumber(result.volumeCuYd, 2) + ' cu yd');
      } else {
        setText($('.glsc__volume-main'), formatNumber(result.volumeCuFt, 1) + ' cu ft');
        setText($('.glsc__volume-secondary'), formatNumber(result.volumeCuYd, 2) + ' cu yd · ' + formatNumber(result.liters, 0) + ' L');
      }
      const weights = config.weights || {};
      const mixParts = ENGINE.mixParts(result.volumeCuFt, config.mix && config.mix.ratios);
      if (mixParts) {
        const divisor = isMetric() ? 1 : ENGINE.constants.LITERS_PER_CUFT;
        const suffix = isMetric() ? ' L' : ' cu ft';
        setText($('.glsc__part--compost'), formatNumber(mixParts.compost * divisor, 1) + suffix);
        setText($('.glsc__part--base'), formatNumber(mixParts.base * divisor, 1) + suffix);
        setText($('.glsc__part--aerator'), formatNumber(mixParts.aerator * divisor, 1) + suffix);
      }
      $('.glsc__base-name').firstChild.textContent = $('.glsc__mix-type').value === 'peat-free' ? 'Coir ' : 'Peat moss ';
      const bestCosts = [];
      cards.forEach((card) => {
        const material = card.dataset.material;
        const weight = ENGINE.estimatedWeight(result.volumeCuFt, safeNumber(weights[material]));
        setText(card.querySelector('.glsc__weight-material'), formatWeight(weight));
        const sizeUnit = marketCode === 'uk' ? 'liter' : 'cuft';
        const count = ENGINE.bagCount(result.volumeCuFt, numberValue(bagSelect), sizeUnit);
        setText(card.querySelector('.glsc__bag-count'), count === null ? '— bags' : count + ' bags');
        const bulkAmount = marketCode === 'uk' ? result.cubicMeters : result.volumeCuYd;
        setText(card.querySelector('.glsc__bulk-volume'), formatNumber(bulkAmount, 2) + (marketCode === 'uk' ? ' m³' : ' cu yd'));
        const bagCost = count === null ? null : ENGINE.totalCost(numberValue(card.querySelector('.glsc__price-bag')), count);
        const bulkCost = ENGINE.totalCost(numberValue(card.querySelector('.glsc__price-bulk')), bulkAmount);
        const bagText = bagCost === null ? '—' : currency(bagCost);
        const bulkText = bulkCost === null ? '—' : currency(bulkCost);
        setText(card.querySelector('.glsc__cost-bag'), bagText); setText(card.querySelector('.glsc__cost-bulk'), bulkText);
        if (bagCost !== null) bestCosts.push({ card, option: card.querySelector('[data-option="bag"]'), cost: bagCost });
        if (bulkCost !== null) bestCosts.push({ card, option: card.querySelector('[data-option="bulk"]'), cost: bulkCost });
      });
      if (bestCosts.length) {
        bestCosts.sort((a, b) => a.cost - b.cost);
        const best = bestCosts[0]; best.card.classList.add('glsc__material--best'); best.card.querySelector('.glsc__cheapest').hidden = false; best.option.classList.add('glsc__option--best');
      }
      const premiumAlert = $('.glsc__alert--premium');
      premiumAlert.hidden = result.volumeCuFt < Number(config.alerts && config.alerts.premium_cuft || 32);
      const premiumLink = $('.glsc__premium-link');
      const premiumUrl = config.links && config.links.premium_article;
      premiumLink.hidden = !premiumUrl;
      if (premiumUrl) { premiumLink.href = premiumUrl; premiumLink.target = '_blank'; premiumLink.rel = 'noopener noreferrer'; }
      const bulkAlert = $('.glsc__alert--bulk');
      bulkAlert.hidden = result.volumeCuYd < Number(config.alerts && config.alerts.bulk_cuyd || 1);
      const bulkLink = $('.glsc__bulk-link');
      const bulkUrl = config.links && config.links.bulk_article;
      bulkLink.hidden = !bulkUrl;
      if (bulkUrl) { bulkLink.href = bulkUrl; bulkLink.target = '_blank'; bulkLink.rel = 'noopener noreferrer'; }
      setText($('.glsc__weight'), formatWeight(ENGINE.estimatedWeight(result.volumeCuFt, safeNumber(weights.blend))));
      setText($('.glsc__price-note'), priceNote());
      writeHash();
    }
    function initializeMarket() {
      marketSelect.value = marketCode;
      fillBagSizes();
      applyMarketPrices();
    }
    marketCode = ['us', 'ca', 'uk'].includes(marketCode) ? marketCode : 'us';
    units = Object.prototype.hasOwnProperty.call(ENGINE.constants.FEET_PER_UNIT, units) ? units : 'ft';
    initializeMarket();
    if (!window.location.hash) {
      const sampleDimensions = units === 'ft' ? [8, 4, 1] : units === 'in' ? [96, 48, 12] : units === 'm' ? [2.4, 1.2, 0.3] : [240, 120, 30];
      lengthInput.value = String(sampleDimensions[0]); widthInput.value = String(sampleDimensions[1]); depthInput.value = String(sampleDimensions[2]);
    }
    unitRadios.forEach((radio) => { radio.checked = radio.value === units; });
    restoreHash();
    calculate();

    [lengthInput, widthInput, depthInput, bedsInput, settlingSelect, bagSelect].forEach((field) => field.addEventListener('input', calculate));
    [settlingSelect, bagSelect, $('.glsc__mix-type')].forEach((field) => field.addEventListener('change', calculate));
    unitRadios.forEach((radio) => radio.addEventListener('change', () => { if (radio.checked) setUnit(radio.value); }));
    marketSelect.addEventListener('change', () => {
      marketCode = ['us', 'ca', 'uk'].includes(marketSelect.value) ? marketSelect.value : 'us';
      fillBagSizes(); applyMarketPrices(); calculate();
    });
    root.querySelectorAll('.glsc__price-bag,.glsc__price-bulk').forEach((field) => field.addEventListener('input', calculate));
    copyButton.addEventListener('click', async () => {
      writeHash();
      const shareUrl = window.location.href;
      try {
        if (navigator.clipboard && window.isSecureContext) await navigator.clipboard.writeText(shareUrl);
        else {
          const temporary = document.createElement('textarea'); temporary.value = shareUrl; temporary.setAttribute('readonly', '');
          temporary.style.position = 'fixed'; temporary.style.left = '-9999px'; document.body.appendChild(temporary); temporary.select();
          const copied = document.execCommand('copy'); temporary.remove(); if (!copied) throw new Error('Clipboard unavailable');
        }
        copyButton.textContent = 'Link copied'; window.setTimeout(() => { copyButton.textContent = 'Copy link'; }, 1800);
      } catch (error) {
        setText($('.glsc__status'), 'Could not copy the link. Copy it from your browser address bar.');
      }
    });
  });
})();
