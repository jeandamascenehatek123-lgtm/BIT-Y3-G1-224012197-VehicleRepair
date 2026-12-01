// Shared JSON helper (Day 9): one definition of "success" for every async feature.
async function apiGet(url, options = {}) {
  const response = await fetch(url, { headers: { Accept: 'application/json' }, ...options });
  let body = {};
  try { body = await response.json(); } catch (_) { /* non-JSON error page */ }
  if (!response.ok) throw new Error(body.message || 'Request failed (' + response.status + ')');
  return body;
}
