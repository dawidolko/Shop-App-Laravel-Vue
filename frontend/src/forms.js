/* The newsletter and contact forms, on the contact page and in the footer. They need a signed-in user. */
import { ref } from "vue";
import { api } from "@/api";
import { useAuthStore } from "@/stores/auth";
import { useMessage } from "@/stores/message";

const empty = () => ({ name: "", email: "", subject: "", message: "" });

export default function useForms() {
  const auth = useAuthStore();
  const message = useMessage();
  const subscribeEmail = ref("");
  const contactForm = ref(empty());

  async function send(path, body, refused, done, clear) {
    if (!auth.user) {
      message.error(refused);
      return;
    }
    try {
      await api(path, { body });
      message.success(done);
      clear();
    } catch (error) {
      message.error(error.message);
    }
  }

  return {
    subscribeEmail,
    contactForm,
    submitSubscribe: () =>
      send("/subscribe", { email: subscribeEmail.value }, "You must be logged in to subscribe", "Subscribed successfully!", () => (subscribeEmail.value = "")),
    submitContact: () =>
      send("/contact", contactForm.value, "You must be logged in to send contact form", "Message sent successfully!", () => (contactForm.value = empty())),
  };
}
