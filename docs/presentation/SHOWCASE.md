<p align="center"><img src="images/banner-en.png" alt="HiTechCloud SSL Certificates for BILLmanager"></p>

# HiTechCloud SSL Certificates for BILLmanager: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

BILLmanager 6 processing module that orders HiTechCloud SSL Certificates for your tariffs.

Download: [PowerPoint](hitechcloud-billmanager-ssl-en.pptx) · [PDF](hitechcloud-billmanager-ssl-en.pdf)

## Certificates sold, renewed and billed in one place

| Before | With this project |
| --- | --- |
| Certificates are ordered by hand and renewals are forgotten | open places the order and pays it from your credit |
| A failed payment can turn into a second order | A retry only settles the open invoice, it never orders twice |
| Failed operations are found only when a customer complains | Errors are stored on the operation; after 10 attempts a task is opened |

## What the processing module does

<img src="images/features-en.png" alt="Order and payment; Tariff mapping; Renewal once per period; Status sync; Explicit suspension; Errors become tasks">

## From paid invoice to a certificate order

<img src="images/flow-en.png" alt="Order paid → Tariff resolved → Ordered and paid → Certificate ordered">

## What install.sh copies

| Part | What it does |
| --- | --- |
| processing/pmhitechcloudssl | Executable that BILLmanager starts for each command |
| etc/xml/ | billmgr_mod_pmhitechcloudssl.xml: module description, settings form, tariff form |
| lib/ + vendor/ | hitechcloud-billmanager-core and the HiTechCloud PHP SDK |
| install.sh, uninstall.sh | Copy into /usr/local/mgr5 and clear the XML cache, or remove |
| Product type | hitechcloudssl (recommended) |

## Install on BILLmanager 6

1. Check SHA256SUMS, unzip and run install.sh as root
2. Add the product type hitechcloudssl
3. Add the processing module, choose OTE and check the connection
4. Create tariffs and link each one to a HiTechCloud product

```bash
unzip hitechcloud-billmanager-ssl-vX.Y.Z.zip
sh hitechcloud-billmanager-ssl/install.sh

# list products, cycles and marked-up prices
export HITECHCLOUD_TOKEN=hbuat_...
cd /usr/local/mgr5/lib/hitechcloud-billmanager-ssl
vendor/bin/hitechcloud-billmanager-catalog \
  ssl --markup=1.2 --rounding=1000
```

## Check these before you sell

- **Not run on a real BILLmanager yet.** Checked with a BILLmanager simulation and the OTE sandbox. Test on your own installation with OTE first
- **Requirements.** BILLmanager 6, php-cli 8.1+ with pdo_mysql, simplexml, dom and proc_open, HiTechCloud token and credit
- **Not implemented.** Tariff import, statistics, password change and control panel login; add-on changes are not forwarded
- **Issuance happens on the portal.** The CSR and domain validation are handled on my.hitechcloud.vn after the order

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-billmanager-ssl-en.pdf)
