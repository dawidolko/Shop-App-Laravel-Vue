/*
 * The pages and their titles. The public demo has no page with a form for personal data: registration and settings lead
 * elsewhere, and the checkout is the one without an address and a card. The addresses of the first version (/category,
 * /brand, /mypanel) lead to the pages that took their place.
 */
import { createRouter, createWebHistory } from "vue-router";
import HomeView from "@/views/HomeView.vue";
import ProductsView from "@/views/ProductsView.vue";
import ProductDetailView from "@/views/ProductDetailView.vue";
import CartView from "@/views/CartView.vue";
import ErrorView from "@/views/ErrorView.vue";
import { DEMO } from "@/api";
import { useAuthStore } from "@/stores/auth";
import { useMessage } from "@/stores/message";

const routes = [
  { path: "/", name: "home", component: HomeView },
  { path: "/products", name: "products", component: ProductsView, meta: { keep: "products", title: "Products" } },
  { path: "/product/:id", name: "product", component: ProductDetailView },
  { path: "/cart", name: "cart", component: CartView, meta: { title: "Cart" } },
  { path: "/checkout", name: "checkout", component: () => import("@/views/CheckoutView.vue"), meta: { title: "Check out", requiresAuth: !DEMO } },
  { path: "/orders", name: "orders", component: () => import("@/views/OrdersView.vue"), meta: { title: "Orders" } },
  { path: "/orders/:id(\\d+)", name: "order", component: () => import("@/views/OrderView.vue"), meta: { title: "Order" } },
  { path: "/about", name: "about", component: () => import("@/views/AboutView.vue"), meta: { title: "About" } },
  { path: "/help", name: "help", component: () => import("@/views/HelpView.vue"), meta: { title: "Help" } },
  { path: "/support", name: "support", component: () => import("@/views/SupportView.vue"), meta: { title: "Support" } },
  { path: "/contact", name: "contact", component: () => import("@/views/ContactView.vue"), meta: { title: "Contact" } },
  { path: "/login", name: "login", component: () => import("@/views/Auth/LoginView.vue"), meta: { title: "Log in", guest: true } },
  { path: "/register", name: "register", component: () => import("@/views/Auth/RegisterView.vue"), meta: { title: "New account", guest: true } },
  { path: "/settings", name: "settings", component: () => import("@/views/Auth/SettingsView.vue"), meta: { title: "Settings", requiresAuth: true } },
  { path: "/category/:category", redirect: ({ params }) => ({ name: "products", params: {}, query: { category: params.category } }) },
  { path: "/brand/:brand", redirect: ({ params }) => ({ name: "products", params: {}, query: { brand: params.brand } }) },
  { path: "/mypanel", redirect: { name: "orders" } },
  { path: "/:rest(.*)*", name: "missing", component: ErrorView, meta: { title: "No such page" } },
];

const offInDemo = { register: "orders", login: "orders", settings: "orders", support: "help", contact: "about" };
if (DEMO) {
  for (const route of routes) {
    if (offInDemo[route.name]) Object.assign(route, { redirect: { name: offInDemo[route.name] }, meta: {} });
  }
}

const TITLE = document.title;

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
  scrollBehavior(to, from, saved) {
    if (saved) return saved;
    if (to.name === "products" && from.name === "products") return false;
    return to.hash ? { el: to.hash } : { top: 0 };
  },
});

router.beforeEach(async (to) => {
  const auth = useAuthStore();
  await auth.getUser();
  if (to.meta.guest && auth.user) return { name: "home" };
  if (to.meta.requiresAuth && !auth.user) {
    useMessage().error("Log in first.");
    return { name: "login" };
  }
});

/* After a change of page the keyboard and the screen reader start at its content, not where the last link was. */
router.afterEach((to, from) => {
  if (to.path !== from.path) document.title = to.meta.title ? `${to.meta.title}, ShopApp` : TITLE;
  if (from.matched.length && to.path !== from.path) document.getElementById("page")?.focus({ preventScroll: true });
});

export default router;
