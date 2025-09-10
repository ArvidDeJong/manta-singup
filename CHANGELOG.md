# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-09-10

### Added

- **Business Information Fields** - Enhanced support for company signups
  - `chamber_of_commerce_number` - Chamber of Commerce registration number
  - `tax_number` - Tax identification number
  - `contact_person` - Primary contact person name
  - `job_title` - Contact person's job title/function
  - All fields are optional and support both individual and business signups

### Changed

- **Configuration Localization** - Updated configuration file to English
  - All comments and descriptions translated from Dutch to English
  - Email subject changed from "Nieuw signupformulier bericht" to "New signup form message"
  - Improved consistency across all configuration values

- **Documentation Updates** - Enhanced README and author information
  - Clarified that the module supports signups for both individuals and companies
  - Added comprehensive business information feature description
  - Added author information: Arvid de Jong (info@arvid.nl)
  - Enhanced support section with contact details

- **Database Schema** - Extended signup table with business fields
  - Added new nullable string columns for business information
  - Maintained backward compatibility with existing data
  - Updated model fillable attributes to include new fields

### Technical Details

- **Laravel 12** compatibility maintained
- **Livewire 3** components updated with new business fields
- **FluxUI** integration for consistent business form styling
- **Backward Compatibility** - All existing functionality preserved

## Support

For support, please signup:

- **Email**: info@arvid.nl
- **Documentation**: See README.md and MODULE_TEMPLATE.md
- **Issues**: Create an issue in the repository

## License

This project is licensed under the MIT License.
