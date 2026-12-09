# Modifications

IncoForm is a modified version of OpnForm (https://github.com/OpnForm/OpnForm),
maintained by Incogia Build (https://github.com/incogiabuild/incoform).
Licensed under the GNU AGPLv3, same as the original (see LICENSE).

## 2026-12-09
- Rebranded user-facing name, logo and links from OpnForm to IncoForm.
- Fixed ReferenceError in client/stores/working_form.js (addBlock used undefined `block`).
- Enabled the Payment block on self-hosted instances
  (client/data/blocks_types.json, PaymentPropertyValidator.php, FormPaymentController.php).
