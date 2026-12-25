<!-- The end of every page. The public demo has no forms, no contact details and no payment icons here. -->
<template>
  <footer id="footer">
    <div v-if="!DEMO" class="subscribe">
      <form class="wide" @submit.prevent="submitSubscribe">
        <h2>Subscribe</h2>
        <label for="footer-subscribe">To get special offers and VIP treatment:</label>
        <div class="subscribe-row">
          <input id="footer-subscribe" v-model="subscribeEmail" type="email" autocomplete="email" placeholder="Enter e-mail" />
          <button type="submit" class="btn btn-accent">Subscribe</button>
        </div>
      </form>
    </div>

    <div class="columns wide">
      <div v-if="DEMO">
        <h2>Demo</h2>
        <p>The products, prices and brands are sample data. Nothing is for sale and nothing is charged.</p>
      </div>
      <form v-else class="contact" @submit.prevent="submitContact">
        <h2>Contact</h2>
        <input v-model="contactForm.name" type="text" autocomplete="name" placeholder="Name" aria-label="Name" required />
        <input v-model="contactForm.email" type="email" autocomplete="email" placeholder="Email" aria-label="Email" required />
        <input v-model="contactForm.subject" type="text" placeholder="Subject" aria-label="Subject" required />
        <input v-model="contactForm.message" type="text" placeholder="Message" aria-label="Message" required />
        <button type="submit" class="btn">Send</button>
      </form>

      <nav aria-label="Footer">
        <h2>About</h2>
        <ul>
          <li><router-link to="/about">About us</router-link></li>
          <li><router-link to="/support">Support</router-link></li>
          <li v-if="!DEMO"><a :href="company.url" target="_blank" rel="noopener noreferrer">Find store</a></li>
          <li><router-link to="/help">Help</router-link></li>
        </ul>
      </nav>

      <div v-if="DEMO">
        <h2>Project</h2>
        <ul>
          <li><a href="https://github.com/dawidolko/Shop-App-Laravel-Vue" target="_blank" rel="noopener">Source code on GitHub</a></li>
          <li>
            <a href="https://github.com/dawidolko/Shop-App-Laravel-Vue/blob/main/CREDITS.md" target="_blank" rel="noopener"
              >Authors and licences of the pictures</a
            >
          </li>
          <li><a href="https://buycoffee.to/dawidolko" target="_blank" rel="noopener">Support the author</a></li>
        </ul>
      </div>
      <div v-else>
        <h2>Store</h2>
        <ul>
          <li><i class="fa fa-fw fa-map-marker" aria-hidden="true"></i> {{ company.name }}</li>
          <li><i class="fa fa-fw fa-phone" aria-hidden="true"></i> {{ company.phone }}</li>
          <li><i class="fa fa-fw fa-envelope" aria-hidden="true"></i> {{ company.email }}</li>
        </ul>
        <h2>We accept</h2>
        <ul>
          <li><i class="fa fa-fw fa-cc-amex" aria-hidden="true"></i> Amex</li>
          <li><i class="fa fa-fw fa-credit-card" aria-hidden="true"></i> Credit card</li>
        </ul>
      </div>
    </div>
  </footer>
</template>

<script setup>
import useForms from "@/forms";
import company from "@/company";
import { DEMO } from "@/api";

const { subscribeEmail, contactForm, submitSubscribe, submitContact } = useForms();
</script>

<style scoped>
footer {
  background: #f1f1f1;
  font-size: 0.9375rem;
}
.subscribe {
  padding: 24px 0;
  background: #1c1c1c;
  color: #fff;
}
.subscribe label {
  margin-bottom: 8px;
  color: #fff;
}
.subscribe-row {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}
.subscribe-row input {
  flex: 1 1 240px;
  max-width: 420px;
}
.columns {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 24px 48px;
  padding-top: 32px;
  padding-bottom: 40px;
}
footer h2 {
  margin: 0 0 8px;
  font-size: 1.0625rem;
}
footer ul {
  margin: 0 0 16px;
  padding: 0;
  list-style: none;
}
footer li a {
  display: inline-block;
  padding: 4px 0;
  text-decoration: underline;
}
.contact input {
  margin-bottom: 8px;
}
</style>
