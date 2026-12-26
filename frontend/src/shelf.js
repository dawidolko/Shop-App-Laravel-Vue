/*
 * The small rules of the shelves, without Vue so that they can be tested: the filters of the list page and their
 * address, the price for 100 g or 100 ml, the bands of the budget and the cost of a delivery.
 * readFilters: What the address of the list page asks for. Anything it cannot mean is left out.
 * writeFilters: The same the other way round: only what differs from the full list, so the address stays
 * short.
 * unitPrice: "500 g" or "30 ml" from the name or the description, as shops show it beside the price.
 * priceParts: 477.85 is written as a large 477 and a small 85, like on the edge of a shelf.
 * flagged: A reduction is worth a red label from 15 percent; nearly every product has a small one.
 */
export const ORDERS = {
  shelf: "Shelf order",
  cheap: "Lowest price",
  dear: "Highest price",
  discount: "Biggest reduction",
  rating: "Best rated",
  name: "Name, A to Z",
};

export const RATINGS = ["4.3", "4.5", "4.8"];

export const BANDS = [
  { text: "Under $25", max: "24.99" },
  { text: "$25 to $100", min: "25", max: "99.99" },
  { text: "$100 to $500", min: "100", max: "499.99" },
  { text: "$500 to $1,000", min: "500", max: "999.99" },
  { text: "$1,000 and up", min: "1000" },
];

const one = (value) => String((Array.isArray(value) ? value[0] : value) ?? "").trim();
const amount = (value) => (/^\d{1,7}(\.\d{1,2})?$/.test(one(value)) ? one(value) : "");

export function readFilters(query) {
  const rating = one(query.rating);
  const sort = one(query.sort);
  return {
    q: one(query.q).slice(0, 100),
    category: one(query.category),
    brand: [query.brand ?? []].flat().map(one).filter(Boolean),
    min: amount(query.min),
    max: amount(query.max),
    rating: RATINGS.includes(rating) ? rating : "",
    sort: sort in ORDERS ? sort : "shelf",
  };
}

export function writeFilters(filters) {
  const query = {};
  for (const [name, value] of Object.entries(filters)) {
    if (value.length && !(name === "sort" && value === "shelf")) query[name] = value;
  }
  return query;
}

export function askApi(filters, page = 1) {
  const asked = new URLSearchParams();
  for (const [name, value] of Object.entries(writeFilters(filters))) {
    for (const each of [value].flat()) asked.append(name === "brand" ? "brand[]" : name, each);
  }
  if (page > 1) asked.set("page", page);
  return asked.toString();
}

export function unitPrice(product) {
  if (!["fragrances", "skincare", "groceries"].includes(product.category)) return null;
  const found = /(\d+)\s?(ml|g)\b/.exec(`${product.title} ${product.description}`);
  return found && { price: (product.final_price / Number(found[1])) * 100, unit: `100 ${found[2]}` };
}

export const deliveryCost = (way, products) => (products >= way.free_from ? 0 : way.price);

export function priceParts(amountDue) {
  const [whole, cents] = Number(amountDue).toFixed(2).split(".");
  return { whole: Number(whole).toLocaleString("en-US"), cents };
}

export const flagged = (product) => product.discount_percentage >= 15;
