import { j as h, r as React } from "./react-vendor-DAatkCok.js";
import { services } from "/assets/ServiceCatalog.js?v=3";

if (!document.querySelector('link[href="/css/home-service-links.css?v=8"]')) {
  const stylesheet = document.createElement("link");
  stylesheet.rel = "stylesheet";
  stylesheet.href = "/css/home-service-links.css?v=8";
  document.head.append(stylesheet);
}

export function HomeServiceLinks() {
  React.useLayoutEffect(() => {
    const hero = document.getElementById("initial-home-hero");
    if (!hero) return;
    hero.hidden = false;
    return () => { hero.hidden = true; };
  }, []);

  const images = {
    EasyBusiness: "ichon9.webp", EasyAI: "ichon8.webp", EasyHome: "ichon7.webp",
    EasyLearn: "ichon10.webp", EasyWeb: "ichon1.webp", EasyVisual: "ichon2.webp",
    EasyConnect: "ichon9.webp", EasySupport: "ichon6.webp", EasyPhone: "ichon7.webp",
    EasyCloud: "ichon9.webp", EasyProtect: "ichon6.webp", EasyLiving: "ichon7.webp",
  };
  return h.jsx("div", { className: "home-service-links", children: h.jsxs("section", { className: "home-service-group", children: [
    h.jsx("h3", { children: "Hauptleistungen" }),
    h.jsx("ul", { "aria-label": "Hauptleistungen", children: services.slice(6).map(service =>
      h.jsx("li", { children: h.jsxs("a", { href: service.href, children: [
        h.jsxs("div", { className: "et-service-card-top", children: [
          h.jsx("img", { className: "home-service-image", src: `/assets/${images[service.name]}`, width: 64, height: 64, loading: "lazy", alt: "" }),
          ["EasySupport", "EasyCloud", "EasyBusiness", "EasyWeb"].includes(service.name) && h.jsx("span", { className: "et-service-badge", children: service.badge }),
        ] }),
        h.jsx("strong", { children: service.name }),
        h.jsx("span", { className: "home-service-label", children: service.label }),
        h.jsx("span", { children: service.description }),
        h.jsx("span", { className: "home-service-details", children: "Details entdecken →" }),
      ] }) }, service.name)).concat(h.jsx("li", { children: h.jsxs("a", { href: "/softwareentwicklung/", children: [
        h.jsx("img", { className: "home-service-image", src: "/assets/ichon1.webp", width: 64, height: 64, loading: "lazy", alt: "" }),
        h.jsx("strong", { children: "Softwareentwicklung" }),
        h.jsx("span", { className: "home-service-label", children: "Apps & Web-Apps" }),
        h.jsx("span", { children: "Individuelle digitale Lösungen für Ihre Ideen und Abläufe." }),
        h.jsx("span", { className: "home-service-details", children: "Details entdecken →" }),
      ] }) }, "softwareentwicklung")) }),
  h.jsx("a", { className: "home-service-all", href: "/it/business/#leistungen", children: "Weitere IT-Leistungen entdecken →" }),
  ] }) });
}
