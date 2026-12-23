# Changelog

All notable changes, after [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).
Versions follow [Semantic Versioning](https://semver.org/); one major
version per version of the API.

## [Unreleased]

## [1.9.0] - 2026-12-23

### Added

- Correct and delete notes and calls: `crm()->activities()->update()` and
  `delete()` with the `Activity::$revision` read before; `Activity::$editedAt`.
- Format of the text of an activity: `Activity::$textFormat`, `textFormat` in
  `NewActivity`, its `note()` and `phoneCall()`, and in the patch of
  `update()` (`Activities::PLAIN`, `Activities::MARKDOWN`).

## [1.8.0] - 2026-12-20

### Added

- Maintain task queues and phases as a tenant admin: `todos()->createQueue()`,
  `updateQueue()`, `createPhase()`, `updatePhase()` and `sortPhases()`.

## [1.7.0] - 2026-12-16

### Added

- Contact roles of companies, e.g. the main and the marketing contact,
  found by their key in the client's system:
  `company()->addresses()->defineContactRole($system, $role, $title, $single = true)`
  creates the role the first time or adopts the one titled `$title`
  (`ContactRoleDefinition`).
- `Addresses::get(..., contacts: true)` also reads
  `Company\Address::$contactRoles` (`list<AddressContactRole>`, null
  when not requested) with `Address::contactRole($role)`: per role its
  contacts (`AddressContactRoleHolder` with `id` and `externalId`),
  `revision`, `changedAt` and the author of the last change
  (`changedByType` `User` or `System`, `changedBySystem`,
  `changedByUserId`, `changedBy($system)`). `AddressContact::$roles` and
  `hasRole()` name the keys a contact holds.
- `Addresses::setContactRole($system, $addressExternalId, $role, ?$contactExternalId, ?int $expectedRevision = null)`
  sets the contact of a single role or empties it with null and answers
  the role with its new revision. With a different revision it throws
  `Exception\ContactRoleChanged` (slug `role-changed`) with the role as
  it is in `current`. Further conflicts carry the slugs `role-missing`,
  `role-not-single`, `contact-missing`, `address-deleted`,
  `address-missing` and `busy`.
- Task queues via `todos()->queues()`, the `queueId` filter on task lists and
  summaries, and optional queue assignment on create and update.
- Task phases via `todos()->phases()`, `Todo::$phase`, the `phaseId` filter on
  task lists and summaries, `NewTodo::$phaseId` and `Changes::phase()`.
- Guest orders: `Quotes::create()` and `ShopOrders::place()` work without
  `withCustomer()` on a channel with `Channel::$guestOrders`; the order
  carries a `GuestCustomer`.
- Vouchers: `Product::$voucher` (`VoucherOffer`) and `Line::$amount`, the
  face value in gross cents; `QuoteLine::$amount`.
- Online payment: `PaymentMethod::$online`, `OrderRequest::$returnUrl`
  and `$cancelUrl`, `PlacedOrder::$payment`, `ShopOrders::payment()` and
  `completePayment()`, the exception `PaymentNotCompleted`.

## [1.6.0] - 2026-11-30

### Added

- `ContactData::position()` sets the job position of a contact person
  created with `provisionContact()`, e.g. `Geschäftsführung`.

## [1.5.0] - 2026-11-28

### Added

- External tags for tag fields that the client's system fills, e.g. the
  trades of a platform: `Company\ExternalTag($externalId, $title)` links a
  tag by its ID in that system, so a new title renames it and the tag keeps
  its Avaro ID.
- `AddressData::externalTags($field, $title, $tags)` replaces the
  address's tags in the field on `provision()`. Avaro finds the field by
  `$field`, a key per system such as `Trades`; the first time it adopts the
  one tag field titled `$title` or creates it. Missing tags are created,
  changed titles renamed; `[]` removes all tags of the address there.
- `company()->addresses()->syncExternalTags($system, $field, $title, $tags)`
  aligns the field's tag list with all tags of the system: creates and
  renames tags and removes the system's tags missing from `$tags` from the
  field and every address. Tags without an ID of the system stay untouched.
  Conflicts carry the slugs `field-ambiguous`, `field-not-tags` and `busy`.

## [1.4.0] - 2026-11-28

### Added

- `company()->addresses()->provisionContact($system, $addressExternalId, $contactExternalId, ContactData)`
  links or creates a contact person of a company by its ID in the
  client's system: a known ID is answered as it is, `ContactData::link($contactId)`
  links an existing contact person without changing it,
  `ContactData::named($firstName, $lastName)` with `title()`, `email()`,
  `phone()` and `mobile()` creates one. Conflicts carry the slugs
  `contact-missing`, `contact-linked-elsewhere`, `address-deleted`,
  `address-missing` and `busy`.
- `Company\AddressContact::$externalId`: the contact's ID in the client's
  own system, null without one (also in `get(..., contacts: true)`).

## [1.3.0] - 2026-11-26

### Added

- `company()->addresses()->get($system, $externalId, contacts: true)` reads
  the contact persons of a company from the CRM (`expand=contacts`, can be
  combined with `additionalFields: true`). Only active contacts outside
  the trash are listed.
- `Company\Address::$contacts` (`list<AddressContact>`, null when not
  requested); new classes `Company\AddressContact` (`id`, `title`,
  `firstName`, `lastName`, `position`, `fields`, with `name()`, `email()`,
  `phone()` and `fieldsOfType()`) and `Company\AddressContactField`
  (`id`, `type`, `scope`, `value`, `primary`).

## [1.2.0] - 2026-11-26

### Added

- `company()->addresses()->update($system, $externalId, AddressChanges, additionalFields: bool)`
  changes the target account and additional fields of a company for a
  user (`asUser()`); only what is set changes. `AddressChanges` has
  `targetAccount()`, `value()`, `clear()` and `tags($fieldId, existing:, new:)`.
- `company()->addresses()->fields()` with `Company\AddressFieldDefinition`
  (type, mandatory, options of a selection) and
  `company()->addresses()->fieldTags($fieldId, $search, $limit)` for tag
  suggestions.

### Changed

- `setTargetAccount()` sends through `update()`; the request is the same.

## [1.1.0] - 2026-11-26

### Added

- `UserLinkRequested` (`user-link-requested`) and `UserLinkRejected`
  (`user-link-rejected`) from `company()->users()->provision()`: an
  employee of the tenant already has the email, so Avaro records a link
  request the tenant approves or rejects instead of creating a user.
- `Company\Address::$targetAccount` (`?bool`) and
  `Company\Address::$additionalFields` (`list<AdditionalField>`, null when
  not requested) with `additionalField($title)`; new classes
  `Company\AdditionalField` and `Company\AdditionalFieldTag`.
- `company()->addresses()->get($system, $externalId, additionalFields: true)`
  reads the additional fields, e.g. KAM-Fit.
- `company()->addresses()->setTargetAccount($system, $externalId, ?bool)`
  sets the target account for a user (`asUser()`), through
  `PATCH /company/addresses/by-external-id/{system}/{externalId}`.
- `Shop\Channel::$pricesPublic`: guests without a customer token get
  prices from `shop()->products()`, the price of the online shop for
  everyone. `priceDisplay` now follows the settings of the client.

### Changed

- `company()->users()->provision()`: first and last name may be empty
  strings; only the email is required.

## [1.0.0] - 2026-11-24

### Added

- `crm()->activities()`: the CRM activities of an address with `list()`,
  `each()` and `get()` (`Activity`, `Call`, `Participant`), and `create()`
  for notes, calls, visits and emails (`NewActivity::note()`,
  `NewActivity::phoneCall()`, `CreatedActivity::$created`).
- `company()->addresses()`: read addresses (companies) by their ID in the
  client's external system and provision them (`AddressData`: only the
  fields set are sent, null clears; `Address::$created`).
- `company()->users()`: read users by their ID in the client's external
  system and provision them (`provision()` creates once, keeps the
  profile; `User::$created`).
- `asUser($externalUserId)` and `ClientCredentials::forUser()`: user
  tokens by token exchange (`UserCredentials`, kept until shortly before
  they expire).
- `todos()`: list with filters and `each()`, counters, assignees, read
  with ETag, create with idempotency key and `sourceKey` (`CreatedTodo`),
  change as Merge Patch (`Changes`) with `If-Match`, delete to the trash;
  `PreconditionFailed` for 412; `AddressReference` with the customer
  number as fallback while the company ID is not linked yet.
- `events()`: channel with legal texts and required details, categories
  with price and attendee limits, upcoming events with free seats,
  booking status and fields, and bookings for one or more attendees with
  idempotency key; `SoldOut` and `NotBookable`, and `event` on conflicts
  of a booking.
- `hotel()`: channel with legal texts and required details, units with rates, pets and fees, calendar per
  unit, availability, quotes and booking requests with idempotency key;
  `stayQuote` on conflicts of a request; `Quote::$priceOnRequest` when a
  night has no seasonal price (no lines, totals 0, still requestable).
- `tags` of a product and a product summary, e.g. `startseite`.

- Client `Avaro` for API v3 over PSR-18 and PSR-17 with `ApiKey`,
  `BasicAuth`, `ClientCredentials` (token kept until shortly before it
  expires, optional `TokenStore`) and `BearerToken`.
- `auth()->customers()`: sign-in, sign-out, profile, password and
  password reset of contacts; `withCustomer($token)` for their calls.
- `Customer::$personalApproach`: how the contact wants to be addressed,
  `ByThem` (formal) or `ByYou` (informal).
- `shop()`: channel, categories, products with prices for a customer,
  catalog changes for a sync, quotes and orders with idempotency key.
- `orders()` and `invoices()` of the signed-in customer, invoices as PDF.
- Errors as exceptions (`ValidationFailed` with the errors per field,
  `TotalChanged` and `QuoteInvalid` with the quote, `TooManyRequests`
  with `retryAfter` …), `Webhooks\Webhook` checks Standard Webhooks.
