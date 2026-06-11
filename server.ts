/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import express from 'express';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { createServer as createViteServer } from 'vite';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const PORT = 3000;
const DATA_FILE = path.join(process.cwd(), 'channels.json');
const NOTICES_FILE = path.join(process.cwd(), 'notices.json');

// Preseeded notices list
const initialNotices = [
  {
    id: 1,
    title: "Welcome to Frendz-Way Live TV!",
    message: "We are pleased to bring you direct IPTV high-definition streams 24/7. Select your favorite category to start watching, and let us know if you find any stream broken.",
    type: "info",
    active: true,
    created_at: "2026-06-10T13:24:00Z"
  }
];

function readNotices(): any[] {
  try {
    if (!fs.existsSync(NOTICES_FILE)) {
      fs.writeFileSync(NOTICES_FILE, JSON.stringify(initialNotices, null, 2), 'utf-8');
      return initialNotices;
    }
    const content = fs.readFileSync(NOTICES_FILE, 'utf-8');
    return JSON.parse(content);
  } catch (error) {
    console.error('Failed to read notices JSON file', error);
    return initialNotices;
  }
}

function writeNotices(notices: any[]): void {
  try {
    fs.writeFileSync(NOTICES_FILE, JSON.stringify(notices, null, 2), 'utf-8');
  } catch (error) {
    console.error('Failed to save notices to JSON file', error);
  }
}

// Preseeded channels catalog
const initialChannels = [
  {
    id: 1,
    name: "Somoy TV",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1735560559088.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1702/output/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 2,
    name: "BTV",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1735561595482.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1709/output/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 3,
    name: "T Sports",
    logo: "https://s3.aynaott.com/storage/9fbf3e9ed22c8cc71c93f25d6cb9be32",
    stream_url: "https://tvsen7.aynaott.com/tsports-hd/tracks-v1a1/mono.ts.m3u8",
    category: "Sports",
    status: "active"
  },
  {
    id: 4,
    name: "Channel I",
    logo: "https://s3.aynaott.com/storage/28931315743beff50fc2c1312b1f8261",
    stream_url: "https://tvsen6.aynaott.com/channeli/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 5,
    name: "NTV",
    logo: "https://s3.aynaott.com/storage/73c39182782a201338070c2f4429e449",
    stream_url: "https://tvsen5.aynaott.com/xV4jEKf3D9zc/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 6,
    name: "Bangla Vision",
    logo: "https://s3.aynaott.com/storage/e86c14566b4d5b6dd68ac37dce4f6043",
    stream_url: "https://tvsen5.aynaott.com/banglavision/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 7,
    name: "RTV",
    logo: "https://s3.aynaott.com/storage/fd634ca672c8294f109225ca42d20991",
    stream_url: "https://tvsen5.aynaott.com/RtvHD/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 8,
    name: "ATN Bangla",
    logo: "https://s3.aynaott.com/storage/a4d2bbdb65b4abc239eaddedda1e5d22",
    stream_url: "https://tvsen5.aynaott.com/atnbangla/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 9,
    name: "Maasranga TV",
    logo: "https://s3.aynaott.com/storage/5db4a54244a315684254b441e92539e2",
    stream_url: "https://tvsen5.aynaott.com/maasrangatv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 10,
    name: "Deepto TV",
    logo: "https://s3.aynaott.com/storage/12462ef0383fa0e927215d56cd51acf8",
    stream_url: "https://tvsen5.aynaott.com/DeeptoTVHD/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 11,
    name: "Duronto TV",
    logo: "https://s3.aynaott.com/storage/1d3d06e02fc9ba45a990b65aebd04ebc",
    stream_url: "https://tvsen5.aynaott.com/durontotv/index.m3u8",
    category: "Kids",
    status: "active"
  },
  {
    id: 12,
    name: "ETV",
    logo: "https://s3.aynaott.com/storage/d805cf57543080b49de8a2621cd54da4",
    stream_url: "https://tvsen6.aynaott.com/etv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 13,
    name: "Somoy News TV",
    logo: "https://s3.aynaott.com/storage/cbadf009eebf7506c7633b3a98a2f042",
    stream_url: "https://tvsen6.aynaott.com/somoytv/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 14,
    name: "T Sports HD",
    logo: "https://s3.aynaott.com/storage/9fbf3e9ed22c8cc71c93f25d6cb9be32",
    stream_url: "https://tvsen5.aynaott.com/tsports/index.m3u8",
    category: "Sports",
    status: "active"
  },
  {
    id: 15,
    name: "Gazi TV",
    logo: "https://s3.aynaott.com/storage/0b4d83d0baf7513beae135e134fced2c",
    stream_url: "https://tvsen5.aynaott.com/Ravc7gPCZpxk/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 16,
    name: "Desh TV",
    logo: "https://s3.aynaott.com/storage/9ef657aca7c0009e4f0675af3b5190d8",
    stream_url: "https://tvsen6.aynaott.com/deshtv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 17,
    name: "Boishakhi TV",
    logo: "https://s3.aynaott.com/storage/ec66cdf9538da75b08112f9ae2f151bc",
    stream_url: "https://tvsen6.aynaott.com/boishakhitv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 18,
    name: "Channel 9",
    logo: "https://s3.aynaott.com/storage/affd223f023a705e3a1c5df263d0a7ef",
    stream_url: "https://tvsen6.aynaott.com/channel9/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 19,
    name: "Channel 24",
    logo: "https://s3.aynaott.com/storage/502b8de24fcfc4443c376270a6e45527",
    stream_url: "https://tvsen6.aynaott.com/channel24/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 20,
    name: "Asian TV",
    logo: "https://s3.aynaott.com/storage/8faf522ac37bfcd9c163145f77a9a024",
    stream_url: "https://tvsen6.aynaott.com/asiantv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 21,
    name: "ATN News",
    logo: "https://s3.aynaott.com/storage/8e9db8284bf110dce597f48674d1968a",
    stream_url: "https://tvsen6.aynaott.com/atnnews/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 22,
    name: "Independent TV",
    logo: "https://s3.aynaott.com/storage/ee4466e6b775bf83f4f5a90a1dc89234",
    stream_url: "https://tvsen6.aynaott.com/independenttv/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 23,
    name: "SA TV",
    logo: "https://s3.aynaott.com/storage/83796140b05a889d37c4c98ed8c43821",
    stream_url: "https://tvsen6.aynaott.com/satv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 24,
    name: "DBC News",
    logo: "https://s3.aynaott.com/storage/e8bb743022a2b6b0ee714bbdb2715cbe",
    stream_url: "https://tvsen6.aynaott.com/dbcnews/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 25,
    name: "Ekhon TV",
    logo: "https://s3.aynaott.com/storage/94ff4123b6c533d0332d63944ccf5868",
    stream_url: "https://tvsen6.aynaott.com/ekhontv/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 26,
    name: "News 24 BD",
    logo: "https://s3.aynaott.com/storage/b102f206ea73dfdbc591e9cf6c8c478d",
    stream_url: "https://tvsen6.aynaott.com/news24/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 27,
    name: "Bangla TV",
    logo: "https://s3.aynaott.com/storage/5b22893ae4e816ef2cf87e63c96e9e08",
    stream_url: "https://tvsen6.aynaott.com/banglatv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 28,
    name: "Ekattor TV",
    logo: "https://s3.aynaott.com/storage/c69d4851784c5fefa6d0117653d227c3",
    stream_url: "https://tvsen6.aynaott.com/ekattorbdtv/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 29,
    name: "Jamuna TV",
    logo: "https://s3.aynaott.com/storage/18c65f48bb15b1e59a8d91b8d1675122",
    stream_url: "https://tvsen6.aynaott.com/jamunatv/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 30,
    name: "Mohona TV",
    logo: "https://s3.aynaott.com/storage/663c8079982ff6a45fc99e78c865a63d",
    stream_url: "https://tvsen6.aynaott.com/mohonatv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 31,
    name: "NEXUS TV",
    logo: "https://s3.aynaott.com/storage/db85422953e3a1652e26b0a14eed92a9",
    stream_url: "https://tvsen6.aynaott.com/nexustv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 32,
    name: "Bijoy TV",
    logo: "https://s3.aynaott.com/storage/589934eb6a1c264a0ee6bf6d82fad81c",
    stream_url: "https://tvsen6.aynaott.com/bijoytv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 33,
    name: "Global TV",
    logo: "https://s3.aynaott.com/storage/bda05e1c2173251baebc20ffe43dea0b",
    stream_url: "https://tvsen6.aynaott.com/globaltvhd/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 34,
    name: "My TV",
    logo: "https://s3.aynaott.com/storage/d93b76211f818fcce66e7f44119ce0be",
    stream_url: "https://tvsen6.aynaott.com/mytv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 35,
    name: "Ananda TV",
    logo: "https://s3.aynaott.com/storage/225c955ff4174c976ab01d7214b3f28f",
    stream_url: "https://tvsen6.aynaott.com/anandatv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 36,
    name: "A sports",
    logo: "https://s3.aynaott.com/storage/f32cb68f73e383cf0e3f12ad2732b902",
    stream_url: "https://tvsen7.aynaott.com/asports-bkp/index.m3u8",
    category: "Sports",
    status: "active"
  },
  {
    id: 37,
    name: "Jamuna TV Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1735560213832.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1701/output/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 38,
    name: "DBC News Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1770186306600.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1728/output/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 39,
    name: "Independent Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1739964387847.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1704/output/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 40,
    name: "Ekattor Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1739963327549.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1705/output/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 41,
    name: "Channel 24 Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1735556516924.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1703/output/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 42,
    name: "News 24 Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1770186895850.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1708/output/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 43,
    name: "ATN News Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1739962961772.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1706/output/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 44,
    name: "Al Jazeera",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1735547218986.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1721/output/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 45,
    name: "Star News",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1770189826301.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1710/output/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 46,
    name: "Deepto Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1742713000749.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1711/output/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 47,
    name: "SATV Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1770187361105.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1720/output/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 48,
    name: "Channel 9 Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1770188008067.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1729/output/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 49,
    name: "Ekhon Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1770189283848.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1713/output/index.m3u8",
    category: "News",
    status: "active"
  },
  {
    id: 50,
    name: "Channel I Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1740567626692.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1723/output/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 51,
    name: "ATN Bangla Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1740553740665.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1722/output/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 52,
    name: "Bangla Vision Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1735561344354.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1715/output/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 53,
    name: "NTV Premium",
    logo: "https://tstatic.akash-go.com/cms-ui/images/custom-content/1735560841094.png",
    stream_url: "https://owrcovcrpy.gpcdn.net/bpk-tv/1716/output/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 54,
    name: "BTV World",
    logo: "https://s3.aynaott.com/storage/b30147b97d86754e4b97fc2989628391",
    stream_url: "https://tvsen6.aynaott.com/btv_world/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 55,
    name: "BTV CTG",
    logo: "https://s3.aynaott.com/storage/00da8a07fb26b2fb79359ee535e4c7bc",
    stream_url: "https://tvsen6.aynaott.com/btvctg/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 56,
    name: "Peace TV Bangla HD",
    logo: "https://s3.aynaott.com/storage/e33b23f7dc3d39008d672952c33069d4",
    stream_url: "https://tvsen7.aynaott.com/PeaceTvBanglaHD/index.m3u8",
    category: "Islamic",
    status: "active"
  },
  {
    id: 57,
    name: "TIME TV USA",
    logo: "https://s3.aynaott.com/storage/111bfd01fb43770e925ca9cf16663f56",
    stream_url: "https://tvsen7.aynaott.com/timetv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 58,
    name: "Channel I (Aynaott)",
    logo: "https://s3.aynaott.com/storage/8e998f20a9cc52cb8eb1f52a5bf38204",
    stream_url: "https://tvsen6.aynaott.com/channeli/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 59,
    name: "NTV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/1a619c9b917eb35898020cd323e415a7",
    stream_url: "https://tvsen5.aynaott.com/ntvbd/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 60,
    name: "Bangla Vision (Aynaott)",
    logo: "https://s3.aynaott.com/storage/788ab3e49b2aa6af247722762ed6e72a",
    stream_url: "https://tvsen5.aynaott.com/banglavision/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 61,
    name: "RTV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/094587a26f2c5e4f2962104728ec8c5d",
    stream_url: "https://tvsen5.aynaott.com/RtvHD/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 62,
    name: "ATN Bangla (Aynaott)",
    logo: "https://s3.aynaott.com/storage/eff41809fca04f7c1da5481e135d7913",
    stream_url: "https://tvsen5.aynaott.com/atnbangla/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 63,
    name: "ETV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/8a1af81802b0728c064c2adabcdc72c8",
    stream_url: "https://tvsen6.aynaott.com/etv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 64,
    name: "Maasranga TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/1b5cb8c7901739cd7d201a38d2ab4737",
    stream_url: "https://tvsen5.aynaott.com/maasrangatv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 65,
    name: "Deepto TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/76717b7a598a30815a1bdb16ecd3af6c",
    stream_url: "https://tvsen5.aynaott.com/DeeptoTVHD/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 66,
    name: "Gazi TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/417a833f6d83021c99bfc3d4176610f4",
    stream_url: "https://tvsen5.aynaott.com/Ravc7gPCZpxk/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 67,
    name: "Desh TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/d10390e5434e8cb44172257abd714beb",
    stream_url: "https://tvsen6.aynaott.com/deshtv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 68,
    name: "Boishakhi TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/58658d4594ca1ff3c5031c9d8e3d9fc0",
    stream_url: "https://tvsen6.aynaott.com/boishakhitv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 69,
    name: "Channel 9 (Aynaott)",
    logo: "https://s3.aynaott.com/storage/a959f06b4fc9e1421f867b6c1601fe43",
    stream_url: "https://tvsen6.aynaott.com/channel9/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 70,
    name: "Asian TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/5282cec3a2e9349b750540d658cf1b6c",
    stream_url: "https://tvsen6.aynaott.com/asiantv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 71,
    name: "SA TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/f710d2ff532cb7e7b75566232c5b72d3",
    stream_url: "https://tvsen6.aynaott.com/satv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 72,
    name: "Duronto TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/51f1530c076c027e431bf18a49613f0b",
    stream_url: "https://tvsen6.aynaott.com/durontotv-live/index.m3u8",
    category: "Kids",
    status: "active"
  },
  {
    id: 73,
    name: "Bangla TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/e42ecfa90e3d6b15bdb7fea5ef673864",
    stream_url: "https://tvsen6.aynaott.com/banglatv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 74,
    name: "BTV NATIONAL HD",
    logo: "https://s3.aynaott.com/storage/9b6f35f73a099b7a5885a970523c5f78",
    stream_url: "https://tvsen6.aynaott.com/btvhd/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 75,
    name: "Ananda TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/897698f593fc07974fc46881a440733d",
    stream_url: "https://tvsen6.aynaott.com/anandatv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 76,
    name: "My TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/c5b2c623863fbe4033d59d52ff7371ac",
    stream_url: "https://tvsen6.aynaott.com/mytv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 77,
    name: "Global TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/ffd7ba9b76ad555933f94bcb7ff26b44",
    stream_url: "https://tvsen6.aynaott.com/globaltvhd/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 78,
    name: "Bijoy TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/f23d6f82c1a16458fe0e4c6f11b8fd87",
    stream_url: "https://tvsen6.aynaott.com/bijoytv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 79,
    name: "NEXUS TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/90635c3edf6e3c8dd92210b7248f1fa0",
    stream_url: "https://tvsen6.aynaott.com/nexustv/index.m3u8",
    category: "Entertainment",
    status: "active"
  },
  {
    id: 80,
    name: "Mohona TV (Aynaott)",
    logo: "https://s3.aynaott.com/storage/663c8079982ff6a45fc99e78c865a63d",
    stream_url: "https://tvsen6.aynaott.com/mohonatv/index.m3u8",
    category: "Entertainment",
    status: "active"
  }
];

// Read channels helper
function readChannels(): any[] {
  try {
    if (!fs.existsSync(DATA_FILE)) {
      fs.writeFileSync(DATA_FILE, JSON.stringify(initialChannels, null, 2), 'utf-8');
      return initialChannels;
    }
    const content = fs.readFileSync(DATA_FILE, 'utf-8');
    const parsed = JSON.parse(content);
    // Dynamic self-healing database upgrade path to receive new channels instantly
    if (Array.isArray(parsed) && parsed.length < 80) {
      fs.writeFileSync(DATA_FILE, JSON.stringify(initialChannels, null, 2), 'utf-8');
      return initialChannels;
    }
    return parsed;
  } catch (error) {
    console.error('Failed to read database schema local JSON file', error);
    return initialChannels;
  }
}

// Write channels helper
function writeChannels(channels: any[]): void {
  try {
    fs.writeFileSync(DATA_FILE, JSON.stringify(channels, null, 2), 'utf-8');
  } catch (error) {
    console.error('Failed to save to JSON file database', error);
  }
}

async function run() {
  const app = express();
  app.use(express.json({ limit: '10mb' }));

  // API endpoints details
  app.get('/api/channels', (req, res) => {
    const channels = readChannels();
    res.json(channels);
  });

  app.get('/api/channels/:id', (req, res) => {
    const channels = readChannels();
    const id = parseInt(req.params.id);
    const ch = channels.find(c => c.id === id);
    if (!ch) {
      res.status(404).json({ error: "Channel not found" });
    } else {
      res.json(ch);
    }
  });

  app.post('/api/channels', (req, res) => {
    const channels = readChannels();
    const { name, logo, stream_url, category, status } = req.body;
    if (!name || !stream_url || !category) {
       res.status(400).json({ error: "Missing required properties" });
       return;
    }

    const nextId = channels.length > 0 ? Math.max(...channels.map(c => c.id)) + 1 : 1;
    const newCh = {
      id: nextId,
      name,
      logo: logo || "https://images.unsplash.com/photo-1598257006458-087169a1f08d?w=320&auto=format&fit=crop&q=80",
      stream_url,
      category,
      status: status === 'inactive' ? 'inactive' : 'active'
    };

    channels.push(newCh);
    writeChannels(channels);
    res.status(201).json(newCh);
  });

  app.put('/api/channels/:id', (req, res) => {
    const channels = readChannels();
    const id = parseInt(req.params.id);
    const index = channels.findIndex(c => c.id === id);

    if (index === -1) {
       res.status(404).json({ error: "Channel doesn't exist" });
       return;
    }

    const { name, logo, stream_url, category, status } = req.body;
    channels[index] = {
      ...channels[index],
      name: name || channels[index].name,
      logo: logo || channels[index].logo,
      stream_url: stream_url || channels[index].stream_url,
      category: category || channels[index].category,
      status: status || channels[index].status
    };

    writeChannels(channels);
    res.json(channels[index]);
  });

  app.delete('/api/channels/:id', (req, res) => {
    let channels = readChannels();
    const id = parseInt(req.params.id);
    const exists = channels.some(c => c.id === id);

    if (!exists) {
       res.status(404).json({ error: "Channel doesn't exist" });
       return;
    }

    channels = channels.filter(c => c.id !== id);
    writeChannels(channels);
    res.json({ success: true });
  });

  // Notice Board Endpoints
  app.get('/api/notices', (req, res) => {
    const notices = readNotices();
    res.json(notices);
  });

  app.post('/api/notices', (req, res) => {
    const notices = readNotices();
    const { title, message, type, active } = req.body;
    if (!title || !message) {
      res.status(400).json({ error: "Title and message are required." });
      return;
    }
    const nextId = notices.length > 0 ? Math.max(...notices.map(n => n.id)) + 1 : 1;
    const newNotice = {
      id: nextId,
      title,
      message,
      type: type || 'info', // info, warning, danger, success
      active: active === false ? false : true,
      created_at: new Date().toISOString()
    };
    notices.push(newNotice);
    writeNotices(notices);
    res.status(201).json(newNotice);
  });

  app.put('/api/notices/:id', (req, res) => {
    const notices = readNotices();
    const id = parseInt(req.params.id);
    const index = notices.findIndex(n => n.id === id);
    if (index === -1) {
      res.status(404).json({ error: "Notice not found." });
      return;
    }
    const { title, message, type, active } = req.body;
    notices[index] = {
      ...notices[index],
      title: title !== undefined ? title : notices[index].title,
      message: message !== undefined ? message : notices[index].message,
      type: type !== undefined ? type : notices[index].type,
      active: active !== undefined ? active : notices[index].active
    };
    writeNotices(notices);
    res.json(notices[index]);
  });

  app.delete('/api/notices/:id', (req, res) => {
    let notices = readNotices();
    const id = parseInt(req.params.id);
    const exists = notices.some(n => n.id === id);
    if (!exists) {
      res.status(404).json({ error: "Notice not found." });
      return;
    }
    notices = notices.filter(n => n.id !== id);
    writeNotices(notices);
    res.json({ success: true });
  });

  // Admin authenticate endpoint route
  app.post('/api/admin/login', (req, res) => {
    const { username, password } = req.body;
    if (username === 'admin' && password === 'Aa112233@') {
      res.json({ success: true, user: { id: 1, username: 'admin' } });
    } else {
      res.status(401).json({ error: 'Invalid username or password' });
    }
  });

  // Reset database back to default 80 channels
  app.post('/api/admin/reset-db', (req, res) => {
    writeChannels(initialChannels);
    res.json({ success: true, channels: initialChannels });
  });

  // Serve static UI inside package
  if (process.env.NODE_ENV !== "production") {
    const vite = await createViteServer({
      server: { middlewareMode: true },
      appType: "spa",
    });
    app.use(vite.middlewares);
  } else {
    const distPath = path.join(process.cwd(), 'dist');
    app.use(express.static(distPath));
    app.get('*', (req, res) => {
      res.sendFile(path.join(distPath, 'index.html'));
    });
  }

  // Listening configurations
  app.listen(PORT, "0.0.0.0", () => {
    console.log(`Node Full-Stack server running on Port http://localhost:${PORT}`);
  });
}

run();
