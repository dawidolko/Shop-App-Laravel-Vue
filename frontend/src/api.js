/*
 * The one way to the Laravel API. VITE_API_URL is its address when it runs on another host; without it the requests go
 * to the same host (Vite passes them on in development). VITE_DEMO=true builds the public demo: guests instead of
 * accounts and no form for personal data.
 */
export const DEMO = import.meta.env.VITE_DEMO === "true";

export const REPO = "https://github.com/dawidolko/Shop-App-Laravel-Vue";

const HOST = import.meta.env.VITE_API_URL ?? "";

export async function api(path, { method, body } = {}) {
  const token = localStorage.getItem("token");
  let response;
  try {
    response = await fetch(`${HOST}/api${path}`, {
      method: method ?? (body ? "POST" : "GET"),
      headers: {
        Accept: "application/json",
        ...(body && { "Content-Type": "application/json" }),
        ...(token && { Authorization: `Bearer ${token}` }),
      },
      body: body && JSON.stringify(body),
    });
  } catch {
    throw new ApiError("The server does not answer. Try again in a moment.");
  }

  const data = await response.json().catch(() => ({}));
  if (response.ok) return data;
  if (response.status === 401) {
    window.dispatchEvent(new Event("signed-out"));
    throw new ApiError(DEMO ? "The guest account is gone, because the demo deletes them every night. Try again to get a new one." : "Your session has ended. Log in again.", {}, 401);
  }
  const tooFast = data.message === "Too Many Attempts.";
  throw new ApiError(tooFast ? "Too many requests. Wait a minute and try again." : data.message, data.errors, response.status);
}

export class ApiError extends Error {
  constructor(message, fields = {}, status = 0) {
    super(message || "Something went wrong. Try again.");
    this.fields = fields;
    this.status = status;
  }
}

/* Pictures under /storage come from Laravel, the free ones of the demo from the pages themselves. */
export const picture = (path) => (path?.startsWith("/storage/") ? HOST + path : path);

export const money = (amount) => Number(amount).toLocaleString("en-US", { style: "currency", currency: "USD" });

export const day = (date) => new Date(date).toLocaleDateString("en-GB", { day: "numeric", month: "long", year: "numeric", hour: "2-digit", minute: "2-digit" });

/* Categories and brands come as "home-decoration" or "Royal_Mirage"; people read "Home decoration" and "Royal Mirage". */
export function label(name) {
  const words = String(name).replace(/[-_]/g, " ");
  return words.charAt(0).toUpperCase() + words.slice(1);
}
