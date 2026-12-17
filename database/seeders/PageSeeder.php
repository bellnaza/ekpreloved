<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Starter text for the information pages. Eleana edits these in Admin → Pages.
 * Terms & Privacy are a plain-language starting point, not legal advice:
 * have them checked before launch.
 */
class PageSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->pages() as $slug => [$title, $description, $body]) {
            Page::firstOrCreate(['slug' => $slug], [
                'title' => $title, 'meta_description' => $description, 'body' => trim($body), 'is_published' => true,
            ]);
        }
    }

    private function pages(): array
    {
        return [
            'about' => ['About EK Preloved', 'A small Malaysian preloved shop: quality-checked clothes and home finds with honest descriptions.', <<<'HTML'
<p>EK Preloved started with a simple idea: good clothes and good things deserve a second home. Every piece we sell is checked by hand, photographed honestly, and described with any flaws clearly mentioned.</p>
<h2>What we sell</h2>
<ul><li>Women's, men's and kids' clothing, from everyday basics to baju kurung and occasion wear</li><li>Baby and children's items that were outgrown long before they were worn out</li><li>Household finds: kitchenware, décor and linen</li></ul>
<h2>Why preloved?</h2>
<p>Buying preloved keeps perfectly good items out of landfill and lets you get better quality for less. Each item is one of a kind, so when it's gone, it's gone.</p>
<h2>Sell with us</h2>
<p>Have things your family no longer uses? You can <a href="/sell">sell them on EK Preloved</a>. We review every listing to keep quality high for buyers.</p>
HTML],
            'how-to-sell' => ['How selling works', 'List your preloved items on EK Preloved, ship them when they sell, and get paid to your bank.', <<<'HTML'
<ol><li><strong>Apply once.</strong> Create an account, then fill in the short seller form with your bank details for payouts. We usually approve within 1–2 working days.</li><li><strong>List your items.</strong> Add clear photos in daylight, the size, the condition and any flaws. Honest listings sell faster.</li><li><strong>We review.</strong> Every listing is checked before it goes live, normally within 1 working day.</li><li><strong>It sells. You ship.</strong> We email you straight away. Pack it nicely and post it within <strong>3 working days</strong>, then enter the courier and tracking number.</li><li><strong>Get paid.</strong> When the buyer confirms they received it (or 3 days after delivery with no problem reported), your earnings become available. Request a payout any time your balance is at least RM 50.</li></ol>
<h2>Fees</h2>
<p>Listing is free. When an item sells, EK Preloved keeps a <strong>15% commission</strong> on the item price. You receive the rest, <strong>plus the shipping fee</strong> the buyer paid, to cover your postage.</p>
<blockquote>Example: you sell a dress for RM 40 and the buyer pays RM 8 shipping. You receive RM 40 − RM 6 commission + RM 8 = <strong>RM 42</strong>.</blockquote>
<h2>What we don't accept</h2>
<ul><li>Counterfeit or replica items</li><li>Underwear, swimwear bottoms or anything unhygienic</li><li>Items with heavy stains, holes or strong smells that aren't clearly shown</li><li>Recalled baby products, car seats, or anything unsafe</li></ul>
HTML],
            'shipping' => ['Shipping', 'Delivery rates and times for orders across Malaysia.', <<<'HTML'
<p>We deliver anywhere in Malaysia. Items from EK Preloved and from each seller are sent as separate parcels, so you may receive more than one.</p>
<table><thead><tr><th>Destination</th><th>First kg</th><th>Each extra kg</th></tr></thead><tbody><tr><td>West Malaysia</td><td>RM 8.00</td><td>RM 3.00</td></tr><tr><td>Sabah, Sarawak &amp; Labuan</td><td>RM 15.00</td><td>RM 3.00</td></tr></tbody></table>
<p><strong>Free shipping</strong> on EK Preloved items when that parcel is RM 150 or more (West Malaysia).</p>
<h2>How long does it take?</h2>
<p>Parcels are posted within 3 working days of payment. Delivery then takes about 2–4 working days in West Malaysia and 4–7 in East Malaysia. You'll get an email with the tracking number as soon as your parcel ships.</p>
HTML],
            'returns' => ['Returns & problems', 'What to do if your preloved item arrives damaged or not as described.', <<<'HTML'
<p>Because every item is preloved and one of a kind, we don't accept returns for change of mind or fit. Please check the measurements and photos before buying, and ask us if you're unsure.</p>
<h2>If something is wrong</h2>
<p>If an item arrives damaged, is not as described, or the wrong item was sent, please tell us <strong>within 3 days of delivery</strong>:</p>
<ol><li>Go to <a href="/account/orders">My orders</a>, open the order and tap <strong>Report a problem</strong>.</li><li>Describe what's wrong. We may ask for photos by WhatsApp.</li><li>We hold the seller's payment while we sort it out, and will offer a refund or another solution where the item really isn't as described.</li></ol>
<p>Approved refunds are returned to your bank account within 7 working days.</p>
HTML],
            'faq' => ['Frequently asked questions', 'Answers about buying, paying, shipping and selling on EK Preloved.', <<<'HTML'
<h3>Are the items clean?</h3>
<p>Yes. Items sold by EK Preloved are washed or cleaned before listing. Sellers must also send items clean and ready to use.</p>
<h3>What do the condition labels mean?</h3>
<p><strong>New with tags</strong>: never worn, original tags attached. <strong>Like new</strong>: worn once or twice, no visible signs of use. <strong>Good</strong>: gently used with minor signs of wear, all mentioned in the listing. <strong>Fair</strong>: visible wear, priced to match, flaws shown in the photos.</p>
<h3>How do I pay?</h3>
<p>By FPX online banking through SecurePay. Choose your bank, log in, and approve the payment. We never see your banking password.</p>
<h3>Why is the item "reserved"?</h3>
<p>Someone is paying for it right now. If they don't finish within 15 minutes it goes back on sale, so check again shortly.</p>
<h3>Do I need an account to buy?</h3>
<p>No, you can check out as a guest. With an account you can track orders, save favourites and sell your own items.</p>
<h3>Can I cancel my order?</h3>
<p>Contact us as soon as possible. If the parcel hasn't been posted yet, we'll cancel and refund it.</p>
HTML],
            'terms' => ['Terms of use', 'The rules for buying and selling on EK Preloved.', <<<'HTML'
<p>These terms apply when you use ekpreloved.com ("EK Preloved", "we"). By buying or selling on the site you agree to them.</p>
<h2>Buying</h2>
<ul><li>Prices are in Ringgit Malaysia (RM) and include the item price; shipping is shown at checkout.</li><li>An order is confirmed only when payment succeeds. Items are held for 15 minutes during payment.</li><li>Preloved items may show signs of use as described in the listing. Problems must be reported within 3 days of delivery (see <a href="/page/returns">Returns &amp; problems</a>).</li></ul>
<h2>Selling</h2>
<ul><li>You must own the items you list, describe them honestly and show any flaws.</li><li>Counterfeit, unsafe, or prohibited items are not allowed and will be removed.</li><li>You agree to post sold items within 3 working days and to provide a valid tracking number.</li><li>EK Preloved deducts a commission (currently 15% of the item price) from each sale. Payouts are made to the bank account you provide once a sale is completed and your balance is at least RM 50.</li><li>We may suspend sellers who repeatedly fail to ship, misdescribe items, or receive valid complaints.</li></ul>
<h2>Our role</h2>
<p>For items listed by sellers, EK Preloved provides the marketplace and handles payment and disputes; the seller is responsible for the item and its description.</p>
<h2>Contact</h2>
<p>Questions about these terms? <a href="/contact">Contact us</a>.</p>
HTML],
            'privacy' => ['Privacy policy', 'How EK Preloved collects and protects your personal data under the PDPA 2010.', <<<'HTML'
<p>We respect your privacy and handle personal data in line with Malaysia's Personal Data Protection Act 2010 (PDPA).</p>
<h2>What we collect</h2>
<ul><li>Name, email, phone number and delivery address, to process and deliver your orders</li><li>For sellers: bank name and account details, to send payouts (stored encrypted)</li><li>Order history and items you save, to run your account</li></ul>
<h2>What we don't collect</h2>
<p>Your online banking login is entered only on your bank's page via SecurePay. We never see or store it.</p>
<h2>Who we share it with</h2>
<ul><li>Sellers receive the name, phone and address needed to ship your parcel</li><li>Couriers receive delivery details</li><li>SecurePay processes your payment</li></ul>
<p>We do not sell your data or share it for advertising.</p>
<h2>Your rights</h2>
<p>You can view and update your details in your account, and ask us to access, correct or delete your data by <a href="/contact">contacting us</a>.</p>
HTML],
        ];
    }
}
