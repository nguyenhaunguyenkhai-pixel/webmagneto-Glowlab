#!/usr/bin/env bash
# Stores the PayPal Sandbox API keys. Run it yourself in Terminal; nothing you type is shown or written to a file.
set -e
cd "$HOME/Sites/magento"
read -r -p "API Username: " U
read -r -s -p "API Password (hidden): " P; echo
read -r -s -p "API Signature (hidden): " S; echo
[ -n "$U" ] && [ -n "$P" ] && [ -n "$S" ] || { echo "A value is empty. Nothing was saved."; exit 1; }
bin/magento config:set paypal/general/merchant_country US >/dev/null
bin/magento config:set paypal/wpp/sandbox_flag 1 >/dev/null
bin/magento config:set paypal/wpp/api_authentication 0 >/dev/null
bin/magento config:set payment/paypal_express/active 1 >/dev/null
bin/magento config:set paypal/wpp/api_username "$U" >/dev/null
bin/magento config:set paypal/wpp/api_password "$P" >/dev/null
bin/magento config:set paypal/wpp/api_signature "$S" >/dev/null
bin/magento cache:flush >/dev/null
echo "Saved. Tell Claude: done."
