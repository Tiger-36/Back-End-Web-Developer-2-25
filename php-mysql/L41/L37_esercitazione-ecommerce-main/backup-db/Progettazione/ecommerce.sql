-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql:3306
-- Creato il: Dic 10, 2026 alle 17:33
-- Versione del server: 8.4.13
-- Versione PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `ordini`
--

CREATE TABLE `ordini` (
  `id` int NOT NULL,
  `id_utente` int NOT NULL,
  `data` datetime NOT NULL,
  `pagamento` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `ordini_prodotti`
--

CREATE TABLE `ordini_prodotti` (
  `ordine_id` int NOT NULL,
  `prodotto_id` int NOT NULL,
  `quantita` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `prodotti`
--

CREATE TABLE `prodotti` (
  `id` int NOT NULL,
  `nome` varchar(255) NOT NULL,
  `descrizione` varchar(255) DEFAULT NULL,
  `categoria` varchar(255) NOT NULL,
  `prezzo` decimal(10,2) NOT NULL,
  `disponibile` tinyint NOT NULL,
  `nome_img` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `prodotti`
--

INSERT INTO `prodotti` (`id`, `nome`, `descrizione`, `categoria`, `prezzo`, `disponibile`, `nome_img`) VALUES
(2, 'Laptop Pro 15', 'Portatile 15 pollici con processore octa-core, 16 GB di RAM e SSD da 512 GB. Ideale per lavoro e sviluppo.', 'hardware', 1199.99, 1, 'https://picsum.photos/seed/laptop-pro-15/600/400'),
(3, 'Monitor UltraWide 34', 'Monitor curvo UltraWide da 34 pollici, risoluzione 3440x1440, 144 Hz, per multitasking e gaming.', 'hardware', 449.00, 1, 'https://picsum.photos/seed/monitor-ultrawide-34/600/400'),
(4, 'Tastiera Meccanica RGB', 'Tastiera meccanica con switch red, retroilluminazione RGB personalizzabile e layout italiano.', 'hardware', 89.90, 1, 'https://picsum.photos/seed/tastiera-meccanica-rgb/600/400'),
(5, 'Mouse Gaming 16K', 'Mouse gaming con sensore da 16000 DPI, 8 pulsanti programmabili e peso regolabile.', 'hardware', 59.99, 1, 'https://picsum.photos/seed/mouse-gaming-16k/600/400'),
(6, 'SSD NVMe 1TB', 'SSD NVMe PCIe 4.0 da 1 TB, velocita di lettura fino a 7000 MB/s, per potenziare il tuo PC.', 'hardware', 109.00, 1, 'https://picsum.photos/seed/ssd-nvme-1tb/600/400'),
(7, 'Webcam Full HD', 'Webcam 1080p con autofocus, microfono stereo integrato e copertura privacy.', 'hardware', 49.90, 1, 'https://picsum.photos/seed/webcam-full-hd/600/400'),
(8, 'Cuffie Wireless ANC', 'Cuffie over-ear wireless con cancellazione attiva del rumore e 30 ore di autonomia.', 'hardware', 149.00, 1, 'https://picsum.photos/seed/cuffie-wireless-anc/600/400'),
(9, 'Stampante Laser WiFi', 'Stampante laser monocromatica con connettivita WiFi, stampa fronte-retro automatica.', 'hardware', 179.00, 0, 'https://picsum.photos/seed/stampante-laser-wifi/600/400'),
(10, 'Router WiFi 6', 'Router WiFi 6 dual-band con velocita fino a 3000 Mbps e 4 porte gigabit.', 'hardware', 129.00, 1, 'https://picsum.photos/seed/router-wifi-6/600/400'),
(11, 'Hub USB-C 7in1', 'Hub USB-C 7 in 1 con HDMI 4K, 2 porte USB 3.0, lettore SD, Ethernet e Power Delivery 100W.', 'hardware', 39.90, 1, 'https://picsum.photos/seed/hub-usb-c-7in1/600/400'),
(12, 'Casse PC 2.1', 'Sistema audio 2.1 per PC con subwoofer da 40W e controllo volume su cavo. ', 'hardware', 69.00, 1, 'https://picsum.photos/seed/casse-pc-21/600/400'),
(13, 'Powerbank 20000mAh', 'Powerbank da 20000 mAh con uscita USB-C Power Delivery 65W, per ricaricare anche il laptop.', 'hardware', 54.90, 0, 'https://picsum.photos/seed/powerbank-20000mah/600/400'),
(14, 'Microfono USB Studio', 'Microfono USB a condensatore con cardioide, braccio articolato e filtro antipop incluso.', 'hardware', 99.00, 1, 'https://picsum.photos/seed/microfono-usb-studio/600/400'),
(15, 'Docking Station 12in1', 'Docking station universale con doppio HDMI 4K, Ethernet gigabit e ricarica laptop fino a 85W.', 'hardware', 189.00, 1, 'https://picsum.photos/seed/docking-station-12in1/600/400'),
(16, 'Sedia Ergonomica Ufficio', 'Sedia da ufficio ergonomica con schienale reclinabile, supporto lombare e braccioli 3D.', 'hardware', 219.00, 1, 'https://picsum.photos/seed/sedia-ergonomica-ufficio/600/400'),
(17, 'Suite Office Annuale', 'Licenza annuale suite per ufficio con word processor, fogli di calcolo e presentazioni.', 'software', 79.00, 1, 'https://picsum.photos/seed/suite-office-annuale/600/400'),
(19, 'Editor Foto Pro', 'Software professionale di fotoritocco con livelli, maschere e correzione colore avanzata.', 'software', 129.00, 1, 'https://picsum.photos/seed/editor-foto-pro/600/400'),
(20, 'Editor Video 4K', 'Programma di montaggio video 4K con effetti, transizioni e correzione colore.', 'software', 149.00, 1, 'https://picsum.photos/seed/editor-video-4k/600/400'),
(22, 'IDE Sviluppo Pro', 'Ambiente di sviluppo integrato professionale con completamento codice, debugger e refactoring.', 'software', 199.00, 1, 'https://picsum.photos/seed/ide-sviluppo-pro/600/400'),
(23, 'Gestione Magazzino', 'Software gestionale per magazzino con tracciamento scorte, ordini e reportistica.', 'software', 249.00, 0, 'https://picsum.photos/seed/gestione-magazzino/600/400'),
(24, 'Fatturazione Elettronica', 'Applicazione per fatturazione elettronica con archiviazione XML e invio automatico SDI.', 'software', 99.00, 1, 'https://picsum.photos/seed/fatturazione-elettronica/600/400'),
(25, 'Macchina Virtuale', 'Software di virtualizzazione per eseguire piu sistemi operativi sulla stessa macchina.', 'software', 89.00, 1, 'https://picsum.photos/seed/macchina-virtuale/600/400'),
(26, 'VPN Sicurezza 1Anno', 'Servizio VPN con 500 server in 60 paesi, crittografia AES-256 e politica no-log.', 'software', 69.90, 1, 'https://picsum.photos/seed/vpn-sicurezza-1anno/600/400'),
(27, 'Corso Python Online', 'Corso online completo di Python, da base a avanzato, con progetti pratici e certificato.', 'software', 39.00, 1, 'https://picsum.photos/seed/corso-python-online/600/400'),
(28, 'Software CAD 2D', 'Software di disegno tecnico CAD 2D per progettazione meccanica e architettonica.', 'software', 299.00, 1, 'https://picsum.photos/seed/software-cad-2d/600/400'),
(29, 'Password Manager Famiglia', 'Gestore di password per 6 utenti con sincronizzazione cloud e autenticazione a due fattori.', 'software', 44.90, 1, 'https://picsum.photos/seed/password-manager-famiglia/600/400'),
(30, 'Pulizia PC Optimizer', 'Utilita per pulizia e ottimizzazione del PC: rimozione file temporanei e gestione avvio.', 'software', 29.90, 0, 'https://picsum.photos/seed/pulizia-pc-optimizer/600/400'),
(31, 'Grafica Vettoriale', 'Software di grafica vettoriale per loghi, illustrazioni e impaginazione professionale.', 'software', 219.00, 1, 'https://picsum.photos/seed/grafica-vettoriale/600/400');

-- --------------------------------------------------------

--
-- Struttura della tabella `utenti`
--

CREATE TABLE `utenti` (
  `id` int NOT NULL,
  `nome` varchar(255) NOT NULL,
  `cognome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `indirizzo` varchar(255) NOT NULL,
  `ruolo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `utenti`
--

INSERT INTO `utenti` (`id`, `nome`, `cognome`, `email`, `password_hash`, `indirizzo`, `ruolo`) VALUES
(1, 'Mario', 'Rossi', 'mariorossi@email.it', '$2y$12$irDbz4wV9U1c8DJgMgRMhu6MPJ9QptDSES6emXaFnmhSFDpyUvM6y', 'Via Roma, 1', 'cliente');

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `ordini`
--
ALTER TABLE `ordini`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_utente` (`id_utente`);

--
-- Indici per le tabelle `ordini_prodotti`
--
ALTER TABLE `ordini_prodotti`
  ADD KEY `ordine_id` (`ordine_id`),
  ADD KEY `prodotto_id` (`prodotto_id`);

--
-- Indici per le tabelle `prodotti`
--
ALTER TABLE `prodotti`
  ADD PRIMARY KEY (`id`);

--
-- Indici per le tabelle `utenti`
--
ALTER TABLE `utenti`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique` (`email`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `ordini`
--
ALTER TABLE `ordini`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la tabella `prodotti`
--
ALTER TABLE `prodotti`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT per la tabella `utenti`
--
ALTER TABLE `utenti`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `ordini`
--
ALTER TABLE `ordini`
  ADD CONSTRAINT `ordini_ibfk_1` FOREIGN KEY (`id_utente`) REFERENCES `utenti` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Limiti per la tabella `ordini_prodotti`
--
ALTER TABLE `ordini_prodotti`
  ADD CONSTRAINT `ordini_prodotti_ibfk_1` FOREIGN KEY (`ordine_id`) REFERENCES `ordini` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `ordini_prodotti_ibfk_2` FOREIGN KEY (`prodotto_id`) REFERENCES `prodotti` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
