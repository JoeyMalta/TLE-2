# Aquarium economy

Feed a fish and tap the drop before it sinks. The shared account balance pays for both helpers and decorations. No Stripe charge, donation or random draw is needed for either.

| Stage | Meals | Eligible drops |
| --- | --- | --- |
| Guppy | 0–4 | 1 coin after each meal |
| Adult | 5–14 | Diamond (10 coins) at meals 5, 8, 11 and 14 |
| Elder | 15+ | Shatki (50 coins) at 15, then every five meals |

Click the egg directly in the aquarium to buy the next 100-coin piece. The next threshold is shown below the egg. After five pieces (500 coins), the helper hatches: first the Seahorse, then Snail. Your partial investment is saved. While the tank is open the Seahorse drops extra food about once per minute when there is room. The Snail sweeps up expired drops earned while it was unlocked. Reopen the tank to collect what the Snail picked up. After both helpers have hatched, coins remain spendable on decorations.

Decorations are sold separately in **Store → Tank decorations**. After buying, choose Left, Middle, Right or Stored. Assigning an occupied spot moves its previous item to storage rather than deleting it. An account's existing coins survive the migration.

## Local verification

1. Run the new migration and build the frontend.
2. Use a fictional account with at least one animal. Feed it, collect a drop, and reload; the balance is unchanged by reloading.
3. Buy a decoration, place it in the middle, and make sure it remains visible after reload.
4. Click the egg five times for 100 coins a piece and confirm that the Seahorse hatches. Reload mid-way to check the investment survives. Repeat for the Snail.
5. The optional unlimited food toggle works only with local environment and explicit opt-in. The normal five-pellet daily allowance remains in production.
