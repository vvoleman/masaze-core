# Anna Lou – údaje salonu (base plugin)

Kontakty, adresa a otevírací doba salonu na jednom místě: **Nastavení → Údaje salonu**. Údaje patří pluginu, ne šabloně, takže při změně šablony nezmizí a plugin poukazů nezávisí na šabloně.

Co plugin dělá:
- Option `annalou_site` přes Settings API (sanitizace, REST `/wp/v2/settings`, capability `manage_options`). Data a sanitizace jsou ve třídě `SiteInfo`, nové pole se přidá v `SiteInfo::fields()`.
- Block Bindings zdroj `annalou/site-info`: libovolný odstavec nebo tlačítko může zobrazit telefon, e-mail, odkaz na rezervace…
- Bloky `annalou/topbar`, `annalou/opening-hours`, `annalou/contact-card`.
- WooCommerce: propsání adresy obchodu, zástupné symboly `{annalou_phone}`, `{annalou_email}`, `{annalou_address}`, `{annalou_hours}` v patičce e-mailů.
- Filtr `annalou_vouchers/site_info` pro plugin poukazů.

Bez pluginu šablona funguje dál: bloky se nevykreslí a navázaná tlačítka mají statický text a odkaz z patternu.

Vývoj běží v repu [masaze-devenv](https://github.com/vvoleman/masaze-devenv) (`make build`, `make check`). Release: `composer release` → `dist/annalou-core-<verze>.zip`.
