# Vvoleman Core

Kontakty, adresa a otevírací doba provozovny na jednom místě: **Nastavení → Údaje provozovny** (`options-general.php?page=vvoleman-core-site-info`). Plugin nezná žádný konkrétní web: výchozí hodnoty jsou prázdné a data konkrétního webu se zadávají v administraci (lokálně je vyplní seed v masaze-devenv). Údaje patří pluginu, ne šabloně, takže při změně šablony nezmizí a plugin poukazů nezávisí na šabloně.

Namespace `Vvoleman\Core`, text domain `vvoleman-core`. Zdrojové texty jsou anglicky, čeština je v `languages/vvoleman-core-cs_CZ.po` (po změně textů `make i18n` v masaze-devenv).

Co plugin dělá:
- Option `vvoleman_core_site_info` přes Settings API (sanitizace, REST `/wp/v2/settings`, capability `manage_options`). Pole popisuje `Domain\Schema` (nové pole = jeden řádek v `Schema::fields()`), čištění `Domain\Sanitizer`, čtení `OptionSiteInfoRepository`.
- PHP API: `Vvoleman\Core\site_info()` (údaje), `Vvoleman\Core\service_prices()`, `Vvoleman\Core\product_faq( $product_id )`.
- Block Bindings zdroj `vvoleman-core/site-info`: libovolný odstavec nebo tlačítko může zobrazit telefon, e-mail, odkaz na rezervace…
- Bloky `vvoleman-core/topbar`, `vvoleman-core/opening-hours`, `vvoleman-core/contact-card`.
- Ceny masáží z produktů WooCommerce (variabilní produkt = masáž, varianta = délka): blok `vvoleman-core/price-table` (ceník z kategorie produktů) a `vvoleman-core/service-prices` (délky a ceny jednoho produktu v šabloně produktu kolekce). Data čte `Integrations\WooServicePrices` za rozhraním `Contracts\ServicePricesProvider`, tabulku skládá `Domain\Pricing\PriceTable`.
- WooCommerce: propsání adresy obchodu, zástupné symboly `{vvoleman_core_phone}`, `{vvoleman_core_email}`, `{vvoleman_core_address}`, `{vvoleman_core_hours}` v patičce e-mailů.
- Časté dotazy produktů: u kategorie produktů (**Produkty → Kategorie → upravit**) a u produktu (záložka **Časté dotazy** v Data produktu, volba „Nezobrazovat časté dotazy z kategorie produktu“). Blok `vvoleman-core/product-faq` na detailu ukáže nejdřív dotazy produktu, pak jeho kategorií včetně nadřazených, stejnou otázku jen jednou; bez dotazů se nevykreslí. Značky `{phone}` (telefon) a `{validity}` (platnost poukazu z vvoleman-vouchers), další přes filtr `vvoleman_core_faq_placeholders`. Uloženo jako JSON v term meta `vvoleman_core_faq` a post meta `_vvoleman_core_faq` (`Faq\FaqRepository`), doména `Domain\Faq\FaqList`, PHP API `Vvoleman\Core\product_faq( $product_id )`.
- Filtr `vvoleman_vouchers/site_info` pro plugin poukazů vvoleman-vouchers.

Bez pluginu šablona funguje dál: bloky se nevykreslí a navázaná tlačítka mají statický text a odkaz z patternu.

Vývoj běží v repu [masaze-devenv](https://github.com/vvoleman/masaze-devenv) (`make build`, `make check`). Release: `composer release` → `dist/vvoleman-core-<verze>.zip`.
