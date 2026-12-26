# ContactSummaryCompaniesInner


## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **UUID** |  | [optional]
**name** | **str** | Ticari unvan, yoksa unvan | [optional]
**job_title** | **str** | Kişinin bu şirketteki görevi | [optional]
**is_primary** | **bool** |  | [optional]

## Example

```python
from imzala_client.models.contact_summary_companies_inner import ContactSummaryCompaniesInner

# TODO update the JSON string below
json = "{}"
# create an instance of ContactSummaryCompaniesInner from a JSON string
contact_summary_companies_inner_instance = ContactSummaryCompaniesInner.from_json(json)
# print the JSON string representation of the object
print(ContactSummaryCompaniesInner.to_json())

# convert the object into a dict
contact_summary_companies_inner_dict = contact_summary_companies_inner_instance.to_dict()
# create an instance of ContactSummaryCompaniesInner from a dict
contact_summary_companies_inner_from_dict = ContactSummaryCompaniesInner.from_dict(contact_summary_companies_inner_dict)
```
[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)
