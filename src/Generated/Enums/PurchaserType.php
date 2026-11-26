<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * Who is buying, where that can exempt the sale: the reasons on the Streamlined
 * exemption certificate in the US, and the purchasers Art. 151 of the VAT
 * Directive names in the EU. Stating it asks the place's own rule; it does not
 * exempt anything by itself. A charity is relieved in Texas and taxed in Alabama.
 * Until the rule's facts and the certificate are stated, the sale is taxed and the
 * line's `limits` say what is missing (`purchaser_exemption_unsettled`,
 * `exemption_certificate_missing`, `purchaser_exemption_not_published`).
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `PurchaserType|string`.
 *
 * Generated from `#/components/schemas/PurchaserType` by bin/generate.php; do not edit.
 */
enum PurchaserType: string
{
    case FederalGovernment = 'federal_government';
    case StateOrLocalGovernment = 'state_or_local_government';
    case TribalGovernment = 'tribal_government';
    case ForeignDiplomat = 'foreign_diplomat';
    case CharitableOrganization = 'charitable_organization';
    case ReligiousOrganization = 'religious_organization';
    case Resale = 'resale';
    case AgriculturalProduction = 'agricultural_production';
    case IndustrialProduction = 'industrial_production';
    case DirectPayPermit = 'direct_pay_permit';
    case DirectMail = 'direct_mail';
    case EducationalOrganization = 'educational_organization';
    case Other = 'other';
    case DiplomaticOrConsular = 'diplomatic_or_consular';
    case InternationalBody = 'international_body';
    case ArmedForces = 'armed_forces';
    case PublicBody = 'public_body';
}
