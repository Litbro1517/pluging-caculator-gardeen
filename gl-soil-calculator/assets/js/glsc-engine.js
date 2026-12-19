(function (root) {
  'use strict';
  const CUFT_PER_CUYD = 27;
  const LITERS_PER_CUFT = 28.316846592;
  const FEET_PER_UNIT = Object.freeze({ ft: 1, in: 1 / 12, m: 3.280839895013123, cm: 0.03280839895013123 });
  const LITERS_PER_BAG_UNIT = Object.freeze({ cuft: 1, liter: 1 / LITERS_PER_CUFT });

  function finitePositive(value) {
    return value !== '' && value !== null && Number.isFinite(Number(value)) && Number(value) > 0;
  }

  function calculateVolume(input) {
    const length = Number(input.length);
    const width = Number(input.width);
    const depth = Number(input.depth);
    const beds = Number(input.beds);
    const settling = Number(input.settling);
    const factor = FEET_PER_UNIT[input.units];
    if (![length, width, depth, beds, settling, factor].every(Number.isFinite) || length <= 0 || width <= 0 || depth <= 0 || beds < 1 || !Number.isInteger(beds) || settling < 0 || ![0, 10, 15].includes(settling)) return { valid: false };
    const volumeCuFt = length * width * depth * factor * factor * factor * beds * (1 + settling / 100);
    if (!Number.isFinite(volumeCuFt) || volumeCuFt <= 0) return { valid: false };
    return { valid: true, volumeCuFt, volumeCuYd: volumeCuFt / CUFT_PER_CUYD, liters: volumeCuFt * LITERS_PER_CUFT, cubicMeters: volumeCuFt * LITERS_PER_CUFT / 1000 };
  }

  function bagCount(volumeCuFt, bagSize, sizeUnit) {
    const factor = LITERS_PER_BAG_UNIT[sizeUnit];
    if (!finitePositive(volumeCuFt) || !finitePositive(bagSize) || !factor) return null;
    const bagCuFt = Number(bagSize) * factor;
    return Number.isFinite(bagCuFt) && bagCuFt > 0 ? Math.ceil(Number(volumeCuFt) / bagCuFt) : null;
  }

  function estimatedWeight(volumeCuFt, poundsPerCuFt) {
    if (!finitePositive(volumeCuFt) || !finitePositive(poundsPerCuFt)) return null;
    const result = Number(volumeCuFt) * Number(poundsPerCuFt);
    return Number.isFinite(result) ? result : null;
  }

  function totalCost(unitPrice, quantity) {
    if (unitPrice === '' || unitPrice === null || !Number.isFinite(Number(unitPrice)) || Number(unitPrice) < 0 || !finitePositive(quantity)) return null;
    const total = Number(unitPrice) * Number(quantity);
    return Number.isFinite(total) ? total : null;
  }

  function mixParts(volumeCuFt, ratios) {
    if (!finitePositive(volumeCuFt) || !ratios || !['compost', 'base', 'aerator'].every((key) => Number.isFinite(Number(ratios[key])) && Number(ratios[key]) >= 0)) return null;
    const sum = Number(ratios.compost) + Number(ratios.base) + Number(ratios.aerator);
    if (sum <= 0) return null;
    return { compost: volumeCuFt * Number(ratios.compost) / sum, base: volumeCuFt * Number(ratios.base) / sum, aerator: volumeCuFt * Number(ratios.aerator) / sum };
  }

  root.GLSCEngine = Object.freeze({ calculateVolume, bagCount, estimatedWeight, totalCost, mixParts, constants: Object.freeze({ CUFT_PER_CUYD, LITERS_PER_CUFT, FEET_PER_UNIT }) });
})(typeof window !== 'undefined' ? window : globalThis);
