/* The rules of src/shelf.js, run by Node itself: npm test. */
import assert from "node:assert/strict";
import test from "node:test";
import { askApi, deliveryCost, priceParts, readFilters, unitPrice, writeFilters } from "../src/shelf.js";

test("filters survive the way into the address and back", () => {
  const filters = { q: "red lentils", category: "groceries", brand: ["Saaf & Khaas"], min: "5", max: "25", rating: "4.3", sort: "cheap" };
  assert.deepEqual(readFilters(writeFilters(filters)), filters);
  assert.deepEqual(writeFilters(readFilters({})), {});
  assert.equal(askApi(filters), "q=red+lentils&category=groceries&brand%5B%5D=Saaf+%26+Khaas&min=5&max=25&rating=4.3&sort=cheap");
});

test("an address that makes no sense asks for the full list", () => {
  const read = readFilters({ min: "-1", max: "1e9", rating: "9", sort: "id;drop", brand: ["", null], q: ["a", "b"] });
  assert.deepEqual(writeFilters(read), { q: "a" });
  assert.equal(readFilters({ q: "x".repeat(500) }).q.length, 100);
});

test("the unit price reads grams and millilitres and leaves gigabytes alone", () => {
  const near = (product, price, unit) => {
    const found = unitPrice(product);
    assert.equal(found.unit, unit);
    assert.ok(Math.abs(found.price - price) < 0.001);
  };
  near({ category: "groceries", title: "Daal Masoor 500 g", description: "", final_price: 19 }, 3.8, "100 g");
  near({ category: "fragrances", title: "Brown Perfume", description: "For men and women, 120 ml.", final_price: 30 }, 25, "100 ml");
  assert.equal(unitPrice({ category: "laptops", title: "Laptop", description: "8 GB of memory", final_price: 900 }), null);
  assert.equal(unitPrice({ category: "groceries", title: "Orange essence", description: "For cakes", final_price: 9 }), null);
});

test("delivery is free from the limit on", () => {
  const way = { price: 9, free_from: 100 };
  assert.equal(deliveryCost(way, 99.99), 9);
  assert.equal(deliveryCost(way, 100), 0);
});

test("a price splits into whole and cents", () => {
  assert.deepEqual(priceParts(1556.256), { whole: "1,556", cents: "26" });
  assert.deepEqual(priceParts(5), { whole: "5", cents: "00" });
});
