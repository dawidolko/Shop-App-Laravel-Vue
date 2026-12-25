<template>
  <footer class="w3-light-grey w3-small w3-center mt-auto" id="footer">
    <div v-if="!DEMO" class="w3-container w3-black w3-padding-32">
      <h2 style="text-align: left; margin-bottom: 10px">Subscribe</h2>
      <p style="text-align: left; margin-bottom: 10px">
        To get special offers and VIP treatment:
      </p>
      <form @submit.prevent="submitSubscribe" style="margin-bottom: 0">
        <p>
          <input
            class="w3-input w3-border"
            type="text"
            placeholder="Enter e-mail"
              aria-label="Enter e-mail"
            v-model="subscribeEmail"
            style="width: 100%" />
        </p>
        <button
          type="submit"
          class="w3-button w3-red w3-margin-bottom"
          style="margin-top: 10px; display: flex">
          Subscribe
        </button>
      </form>
    </div>

    <div class="w3-row-padding">
      <div v-if="DEMO" class="w3-col s12 m4">
        <h3 class="footer-title">DEMO:</h3>
        <p class="footer-line">
          The products, prices and brands are sample data. Nothing is for sale and nothing is charged.
        </p>
      </div>
      <div v-else class="w3-col s12 m4">
        <h3 class="footer-title">CONTACT:</h3>
        <p class="footer-line">Questions? Go ahead.</p>
        <form @submit.prevent="submitContact">
          <p class="footer-line">
            <input
              class="w3-input w3-border"
              type="text"
              placeholder="Name"
              aria-label="Name"
              v-model="contactForm.name"
              required />
          </p>
          <p class="footer-line">
            <input
              class="w3-input w3-border"
              type="text"
              placeholder="Email"
              aria-label="Email"
              v-model="contactForm.email"
              required />
          </p>
          <p class="footer-line">
            <input
              class="w3-input w3-border"
              type="text"
              placeholder="Subject"
              aria-label="Subject"
              v-model="contactForm.subject"
              required />
          </p>
          <p class="footer-line">
            <input
              class="w3-input w3-border"
              type="text"
              placeholder="Message"
              aria-label="Message"
              v-model="contactForm.message"
              required />
          </p>
          <button type="submit" class="w3-button w3-block w3-black">
            Send
          </button>
        </form>
      </div>

      <div class="w3-col s12 m4">
        <h3 class="footer-title">ABOUT:</h3>
        <p class="footer-line">
          <router-link to="/about">About us</router-link>
        </p>
        <p class="footer-line">
          <router-link to="/support">Support</router-link>
        </p>
        <p v-if="!DEMO" class="footer-line">
          <a
            :href="company.url"
            target="_blank"
            rel="noopener noreferrer"
            >Find store</a
          >
        </p>
        <p class="footer-line">
          <router-link to="/help">Help</router-link>
        </p>
      </div>

      <div v-if="DEMO" class="w3-col s12 m4">
        <h3 class="footer-title">PROJECT:</h3>
        <p class="footer-line">
          <a href="https://github.com/dawidolko/Shop-App-Laravel-Vue" target="_blank" rel="noopener">Source code on GitHub</a>
        </p>
        <p class="footer-line">
          <a
            href="https://github.com/dawidolko/Shop-App-Laravel-Vue/blob/main/CREDITS.md"
            target="_blank"
            rel="noopener"
            >Authors and licences of the pictures</a
          >
        </p>
        <p class="footer-line">
          <a href="https://buycoffee.to/dawidolko" target="_blank" rel="noopener">Support the author</a>
        </p>
      </div>
      <div v-else class="w3-col s12 m4 w3-justify">
        <h3 class="footer-title">STORE:</h3>
        <p class="footer-line">
          <i aria-hidden="true" class="fa fa-fw fa-map-marker"></i> {{ company.name }}
        </p>
        <p class="footer-line">
          <i aria-hidden="true" class="fa fa-fw fa-phone"></i> {{ company.phone }}
        </p>
        <p class="footer-line">
          <i aria-hidden="true" class="fa fa-fw fa-envelope"></i> {{ company.email }}
        </p>

        <h3 class="footer-title">WE ACCEPT:</h3>
        <p class="footer-line"><i aria-hidden="true" class="fa fa-fw fa-cc-amex"></i> Amex</p>
        <p class="footer-line">
          <i aria-hidden="true" class="fa fa-fw fa-credit-card"></i> Credit Card
        </p>
        <br />
        <i aria-hidden="true" class="fa fa-facebook-official w3-hover-opacity w3-large"></i>
        <i aria-hidden="true" class="fa fa-instagram w3-hover-opacity w3-large"></i>
        <i aria-hidden="true" class="fa fa-snapchat w3-hover-opacity w3-large"></i>
        <i aria-hidden="true" class="fa fa-pinterest-p w3-hover-opacity w3-large"></i>
        <i aria-hidden="true" class="fa fa-twitter w3-hover-opacity w3-large"></i>
        <i aria-hidden="true" class="fa fa-linkedin w3-hover-opacity w3-large"></i>
      </div>
    </div>

  </footer>
</template>

<script setup>
import { RouterLink } from "vue-router";
import useForms from "@/forms";
import company from "@/company";
import { DEMO } from "@/api";

const { subscribeEmail, contactForm, submitSubscribe, submitContact } = useForms();
</script>

<style scoped>
.mt-auto {
  margin-top: auto;
}
.footer-title {
  margin-top: 10px;
  font-size: 18px;
}
.footer-line {
  margin-top: 10px;
}
.footer-line a {
  text-decoration: underline;
}
.w3-hover-opacity {
  margin: 5px;
}
.w3-button {
  margin-top: 10px;
  margin-bottom: 10px;
  border-radius: 5px;
}
@media screen and (min-width: 640px) {
  footer {
    margin-left: 250px;
    z-index: 10;
    position: relative;
  }
}
</style>
