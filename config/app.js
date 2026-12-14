// ===== 0. PENGATURAN (ISI SESUAI AKUN ANDA) =====
const CONFIGURATOR_ID = "demoConfigurator"; // ganti dengan configuratorId dari Roomle
const ITEM_ID = "tokoku:meja_simple";       // ID komponen di katalog Anda

// Library embedding Roomle (path file mengikuti docs; cek versi di npm)
import RoomleConfiguratorApi from "https://cdn.jsdelivr.net/npm/@roomle/embedding-lib/roomle-configurator-api.es.min.js";

// ===== 1. DATA =====
// Sama dengan parameters di meja_simple.json (lebar dalam mm)
const komponen = {
  id: ITEM_ID,
  label: "Meja Simple",
  parameters: [
    { key: "width", type: "Decimal", label: "Lebar (mm)", defaultValue: 1200,
      validGroups: [{ values: [1000, 1200, 1600] }] },
    { key: "color", type: "Enum", label: "Warna", defaultValue: "oak",
      validGroups: [{ values: ["oak", "walnut", "white"] }] }
  ]
};

const config = {};       // pilihan user saat ini
let configurator = null; // instance Roomle
let roomleParams = [];   // daftar parameter asli dari Roomle

const statusEl = document.getElementById("status");

// ===== 2. START ROOMLE =====
async function startRoomle() {
  try {
    const domElement = document.getElementById("configurator-container");

    // Buat configurator sekaligus memuat item
    configurator = await RoomleConfiguratorApi.createConfigurator(
      CONFIGURATOR_ID,
      domElement,
      { id: ITEM_ID }
    );

    // Ambil objek parameter asli (butuh fitur "extended" di lisensi Roomle)
    roomleParams = await configurator.extended.getParametersOfRootComponent();
    console.log("Parameter dari Roomle:", roomleParams);

    statusEl.textContent = "Konfigurator siap.";
  } catch (err) {
    console.error(err);
    statusEl.textContent =
      "Gagal memuat Roomle (cek configuratorId, domain, dan ID item). Detail di console.";
  }
}

// ===== 3. KIRIM PERUBAHAN KE ROOMLE =====
async function kirimKeRoomle(key, value) {
  if (!configurator) return;
  const param = roomleParams.find((p) => p.key === key);
  if (!param) {
    console.warn("Parameter tidak ditemukan di Roomle:", key);
    return;
  }
  await configurator.extended.setParameterOfRootComponent(param, String(value));
}

// ===== 4. FORM DROPDOWN DARI DATA =====
function render() {
  document.getElementById("judul").textContent = komponen.label;
  const form = document.getElementById("form");

  komponen.parameters.forEach((p) => {
    config[p.key] = p.defaultValue;

    const wrap = document.createElement("div");
    wrap.className = "field";
    wrap.innerHTML = `<label for="${p.key}">${p.label}</label>`;

    const sel = document.createElement("select");
    sel.id = p.key;
    p.validGroups[0].values.forEach((v) => {
      const opt = document.createElement("option");
      opt.value = v;
      opt.textContent = v;
      if (v === p.defaultValue) opt.selected = true;
      sel.appendChild(opt);
    });

    sel.addEventListener("change", () => {
      config[p.key] = p.type === "Decimal" ? parseFloat(sel.value) : sel.value;
      tampilkanJson();
      kirimKeRoomle(p.key, sel.value); // <- ubah model 3D
    });

    wrap.appendChild(sel);
    form.appendChild(wrap);
  });

  tampilkanJson();
}

function tampilkanJson() {
  document.getElementById("output").textContent = JSON.stringify(
    { item: komponen.id, parameters: config }, null, 2
  );
}

// ===== 5. JALANKAN =====
render();
startRoomle();
