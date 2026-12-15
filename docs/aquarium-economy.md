# Aquarium economy

Feed a fish and tap the drop before it sinks. The balance is called **Reef Points** (Rifpunten in Dutch). It pays for both helpers and decorations. No Stripe charge, donation or random draw is needed for either.

Each stage drops something different, so you see straight away which drop is worth more. Sea glass fits the story of cleaning up litter on the coast. Prices and rules did not change.

| Stage | Meals | Eligible drops |
| --- | --- | --- |
| Guppy | 0–4 | Shell (1 Reef Point) after each meal |
| Adult | 5–14 | Sea glass (10 Reef Points) at meals 5, 8, 11 and 14 |
| Elder | 15+ | Pearl (50 Reef Points) at 15, then every five meals |

Now and then a piece of litter (a plastic bottle, a drink can or a plastic bag) drifts through the tank. Tap it before it drifts away to clean it up and earn 5 Reef Points. The server decides when litter appears: at most once every 90 seconds and 10 times a day per account, and only when you have an animal in your tank. Litter is not collected by the Snail.

Click the egg directly in the aquarium to buy the next piece of 100 Reef Points. The next threshold is shown below the egg. After five pieces (500 Reef Points), the helper hatches: first the Seahorse, then Snail. Your partial investment is saved. While the tank is open the Seahorse brings an extra pellet about once per minute: you see it swim to one of your animals, drop the pellet there and swim back. It does this when you have room for food (fewer than 8 pellets); in the local demo with unlimited food it always comes. The Snail crawls over the bottom to drops you leave lying and picks them up just before they would disappear. You then see "Your Snail picked up ..." and the Reef Points are added. It only collects drops earned after it hatched, and never litter. After both helpers have hatched, Reef Points remain spendable on decorations.

Decorations are sold separately in **Store → Tank decorations**. After buying, choose Left, Middle, Right or Stored. Assigning an occupied spot moves its previous item to storage rather than deleting it. An account's existing balance survives the migration. In the database the column is still `users.coins`; only the name in the interface changed.

## Local verification

1. Run the new migration and build the frontend.
2. Use a fictional account with at least one animal. Feed it, collect a drop, and reload; the balance is unchanged by reloading.
3. Buy a decoration, place it in the middle, and make sure it remains visible after reload.
4. Click the egg five times for 100 Reef Points a piece and confirm that the Seahorse hatches. Reload mid-way to check the investment survives. Repeat for the Snail.
5. The optional unlimited food toggle works only with local environment and explicit opt-in. The normal five-pellet daily allowance remains in production.
