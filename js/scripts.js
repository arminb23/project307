const form = document.querySelector("#scoutForm");
const message = document.querySelector("#confirmation");
const submitButton = form.querySelector('button[type="submit"]');
const submitText = submitButton.textContent.trim();

const ratings = [
  ["pace", "Tempo"],
  ["shooting", "Schuss"],
  ["passing", "Passspiel"],
  ["dribbling", "Dribbling"],
  ["defending", "Verteidigung"],
  ["physical", "Physis"],
  ["technique", "Technik"]
];

function erstelleBewertungen() {
  const liste = document.querySelector("#ratings");
  const fragment = document.createDocumentFragment();

  for (const [feld, bezeichnung] of ratings) {
    const id = `rating-${feld}`;
    const box = document.createElement("div");
    box.className = "rating";
    box.innerHTML = `<div class="rating-head"><label for="${id}">${bezeichnung}</label><output id="${id}-output" for="${id}">50 / 99</output></div>`;

    const slider = document.createElement("input");
    slider.type = "range";
    slider.id = id;
    slider.name = feld;
    slider.min = "1";
    slider.max = "99";
    slider.step = "1";
    slider.value = "50";
    slider.setAttribute("aria-describedby", `${id}-output`);
    box.append(slider);
    fragment.append(box);
  }

  liste.replaceChildren(fragment);
}

function zeigeMeldung(text, typ) {
  message.replaceChildren(document.createTextNode(text));
  message.className = `message message--${typ}`;
  message.hidden = false;
}

function markiere(feld) {
  if (feld === "position") {
    document.querySelector("#position-group")?.setAttribute("aria-invalid", "true");
    return;
  }
  const element = Array.from(form.elements).find((feldElement) => feldElement.name === feld);
  if (element?.type === "range") {
    element.closest(".rating")?.setAttribute("aria-invalid", "true");
    return;
  }
  element?.setAttribute("aria-invalid", "true");
}

function zeigeFehler(fehler, titel = "Bitte prüfe deine Angaben:") {
  zeigeMeldung(titel, "error");
  const liste = document.createElement("ul");

  for (const [feld, text] of Object.entries(fehler)) {
    const punkt = document.createElement("li");
    punkt.textContent = text;
    liste.append(punkt);
    markiere(feld);
  }

  message.append(liste);
  const erstesFeld = Object.keys(fehler)[0];
  const fokuselement = erstesFeld === "position"
    ? form.querySelector('input[name="position"]')
    : Array.from(form.elements).find((feld) => feld.name === erstesFeld);
  fokuselement?.focus();
  message.scrollIntoView({ behavior: "smooth", block: "center" });
}

function zeichenlaenge(wert) {
  return [...wert].length;
}

function pruefeImBrowser() {
  const fehler = {};
  const felder = form.elements;
  const namen = [
    ["first_name", "Vorname"],
    ["last_name", "Nachname"]
  ];

  for (const [feld, bezeichnung] of namen) {
    const eingabe = felder[feld];
    if (!eingabe.value.trim() || zeichenlaenge(eingabe.value) > 100) {
      fehler[feld] = `${bezeichnung} muss ausgefüllt sein und darf höchstens 100 Zeichen lang sein.`;
    }
  }

  const alter = felder.age.value;
  if (!alter || !Number.isInteger(Number(alter)) || Number(alter) < 5 || Number(alter) > 99) {
    fehler.age = "Das Alter muss eine ganze Zahl von 5 bis 99 sein.";
  }

  const positionen = [
    "Torwart", "Innenverteidiger", "Aussenverteidiger", "Defensives Mittelfeld",
    "Zentrales Mittelfeld", "Offensives Mittelfeld", "Flügelspieler", "Stürmer"
  ];
  const position = form.querySelector('input[name="position"]:checked')?.value || "";
  if (!positionen.includes(position)) {
    fehler.position = "Bitte wähle eine gültige Position.";
  }

  for (const [feld, bezeichnung] of ratings) {
    const wert = Number(felder[feld].value);
    if (!Number.isInteger(wert) || wert < 1 || wert > 99) {
      fehler[feld] = `${bezeichnung} muss zwischen 1 und 99 liegen.`;
    }
  }

  const maxLaengen = {
    nationality: ["Nationalität", 100],
    club: ["Verein", 150],
    market_value: ["Marktwert", 100],
    strengths: ["Stärken", 5000],
    weaknesses: ["Entwicklungspotenzial", 5000],
    notes: ["Notizen", 5000]
  };
  for (const [feld, [bezeichnung, max]] of Object.entries(maxLaengen)) {
    if (zeichenlaenge(felder[feld].value) > max) {
      fehler[feld] = `${bezeichnung} darf höchstens ${max} Zeichen lang sein.`;
    }
  }

  const auswahlwerte = {
    strong_foot: ["Rechts", "Links", "Beidfüssig"],
    potential: ["Sehr hoch", "Hoch", "Mittel", "Begrenzt"],
    transfer_interest: ["Sehr hoch", "Mittel", "Gering"],
    recommendation: ["Unbedingt verpflichten", "Weiter beobachten", "Nur bei passendem Preis", "Nicht verpflichten"]
  };
  for (const [feld, erlaubt] of Object.entries(auswahlwerte)) {
    if (felder[feld].value && !erlaubt.includes(felder[feld].value)) {
      fehler[feld] = "Bitte wähle einen gültigen Wert.";
    }
  }

  return fehler;
}

function loescheFeldfehler() {
  form.querySelectorAll('[aria-invalid="true"]').forEach((feld) => {
    feld.removeAttribute("aria-invalid");
  });
}

erstelleBewertungen();
form.addEventListener("input", (event) => {
  const feld = event.target;
  if (feld.matches('input[type="range"]')) {
    document.querySelector(`#${feld.id}-output`).textContent = `${feld.value} / 99`;
  }
  feld.removeAttribute("aria-invalid");
  feld.closest(".rating")?.removeAttribute("aria-invalid");
  if (feld.name === "position") document.querySelector("#position-group")?.removeAttribute("aria-invalid");
});
form.addEventListener("change", (event) => {
  const feld = event.target;
  feld.removeAttribute("aria-invalid");
  feld.closest(".rating")?.removeAttribute("aria-invalid");
  if (feld.name === "position") document.querySelector("#position-group")?.removeAttribute("aria-invalid");
});

form.addEventListener("submit", async (event) => {
  event.preventDefault();
  loescheFeldfehler();
  message.hidden = true;

  const browserFehler = pruefeImBrowser();
  if (Object.keys(browserFehler).length > 0) {
    zeigeFehler(browserFehler);
    return;
  }

  submitButton.disabled = true;
  submitButton.textContent = "Wird gespeichert …";

  try {
    const response = await fetch("anfrage.php", {
      method: "POST",
      body: new FormData(form)
    });
    const daten = await response.json();

    if (!response.ok || daten.ok !== true) {
      if (daten.fehler && Object.keys(daten.fehler).length > 0) {
        zeigeFehler(daten.fehler, daten.meldung || "Bitte prüfe deine Angaben:");
      } else {
        zeigeMeldung(daten.meldung || "Der Bericht konnte nicht gespeichert werden. Bitte prüfe deine Angaben.", "error");
        message.scrollIntoView({ behavior: "smooth", block: "center" });
      }
      return;
    }

    zeigeMeldung(daten.meldung, "success");
    form.reset();
    for (const [feld] of ratings) {
      document.querySelector(`#rating-${feld}-output`).textContent = "50 / 99";
    }
    message.scrollIntoView({ behavior: "smooth", block: "center" });
  } catch (error) {
    zeigeMeldung("Keine Verbindung zum Server. Bitte starte den PHP-Server und versuche es erneut.", "error");
    message.scrollIntoView({ behavior: "smooth", block: "center" });
  } finally {
    submitButton.disabled = false;
    submitButton.textContent = submitText;
  }
});


