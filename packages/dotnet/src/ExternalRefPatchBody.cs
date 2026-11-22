using ImzalaApiClient.Model;
using Newtonsoft.Json;
using Newtonsoft.Json.Linq;

namespace ImzalaSdk;

/// <summary>
/// Wire body for <c>PATCH /api/v1/demands/{id}/external-ref</c>.
///
/// The generated <see cref="ApiV1DemandsIdExternalRefPatchRequest"/> refuses a
/// <c>null</c> <c>external_ref</c> in its constructor, but <c>null</c> is the
/// documented way to clear the tracking number. This wrapper always sends the
/// one key, as <c>null</c> when the caller passes <c>null</c>.
/// </summary>
[JsonConverter(typeof(ExternalRefPatchBodyConverter))]
internal sealed class ExternalRefPatchBody : ApiV1DemandsIdExternalRefPatchRequest
{
    public ExternalRefPatchBody(string? externalRef)
        : base(externalRef ?? string.Empty)
    {
        Value = externalRef;
    }

    internal string? Value { get; }
}

internal sealed class ExternalRefPatchBodyConverter : JsonConverter
{
    public override bool CanRead => false;

    public override bool CanConvert(Type objectType) => objectType == typeof(ExternalRefPatchBody);

    public override void WriteJson(JsonWriter writer, object? value, JsonSerializer serializer)
    {
        var body = (ExternalRefPatchBody)value!;
        new JObject { ["external_ref"] = body.Value is null ? JValue.CreateNull() : new JValue(body.Value) }.WriteTo(writer);
    }

    public override object ReadJson(JsonReader reader, Type objectType, object? existingValue, JsonSerializer serializer) =>
        throw new NotSupportedException();
}
