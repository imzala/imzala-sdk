package org.imzala;

import com.fasterxml.jackson.core.type.TypeReference;
import com.fasterxml.jackson.databind.ObjectMapper;
import org.imzala.EnvelopeTest.LocalServer;
import org.imzala.EnvelopeTest.Reply;
import org.imzala.client.generated.model.ApiV1DemandsIdExternalRefPatch200ResponseData;
import org.junit.jupiter.api.AfterEach;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.params.ParameterizedTest;
import org.junit.jupiter.params.provider.ValueSource;

import java.io.IOException;
import java.net.URI;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;
import java.util.UUID;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertFalse;
import static org.junit.jupiter.api.Assertions.assertNotNull;
import static org.junit.jupiter.api.Assertions.assertNull;
import static org.junit.jupiter.api.Assertions.assertThrows;
import static org.junit.jupiter.api.Assertions.assertTrue;

/**
 * API 1.18.0 tracking number (external_ref), checked on the wire against a
 * local HTTP server: PATCH path and body, the list filter, the create body and
 * that the PATCH is never retried.
 */
class ExternalRefTest {

  private static final ObjectMapper JSON = new ObjectMapper();
  private static final UUID DEMAND = UUID.fromString("11111111-1111-4111-8111-111111111111");
  private static final String REF = "SIP-2026-00042";

  private final List<LocalServer> servers = new ArrayList<>();

  @AfterEach
  void stopServers() {
    servers.forEach(LocalServer::stop);
    servers.clear();
  }

  private LocalServer server(Reply... replies) throws IOException {
    LocalServer s = new LocalServer(List.of(replies));
    servers.add(s);
    return s;
  }

  private static Imzala client(LocalServer s) {
    return new Imzala("imz_test", s.baseUrl, 5_000, 2, 1);
  }

  private static Reply ok(Object data) {
    return new Reply(200, Map.of("success", true, "data", data));
  }

  private static Map<String, Object> json(String body) throws IOException {
    return JSON.readValue(body, new TypeReference<Map<String, Object>>() {});
  }

  @Test
  void updateExternalRefPatchesOnlyExternalRef() throws IOException {
    LocalServer srv = server(ok(Map.of("id", DEMAND.toString(), "external_ref", REF)));
    ApiV1DemandsIdExternalRefPatch200ResponseData result = client(srv).demands().updateExternalRef(DEMAND, REF);
    assertEquals(REF, result.getExternalRef());
    assertNotNull(result.getId());
    assertEquals("PATCH", srv.calls.get(0).method);
    assertEquals("/api/v1/demands/" + DEMAND + "/external-ref", srv.calls.get(0).uri);
    assertEquals(Map.of("external_ref", REF), json(srv.calls.get(0).body));
  }

  @Test
  void nullClearsTheValueAndIsSentExplicitly() throws IOException {
    Map<String, Object> data = new HashMap<>();
    data.put("id", DEMAND.toString());
    data.put("external_ref", null);
    LocalServer srv = server(new Reply(200, Map.of("success", true, "data", data)));
    ApiV1DemandsIdExternalRefPatch200ResponseData result = client(srv).demands().updateExternalRef(DEMAND, null);
    assertNull(result.getExternalRef());
    Map<String, Object> body = json(srv.calls.get(0).body);
    assertTrue(body.containsKey("external_ref"), "null must reach the wire: " + body);
    assertNull(body.get("external_ref"));
    assertEquals(1, body.size());
  }

  @ParameterizedTest
  @ValueSource(strings = {"EXTERNAL_REF_INVALID", "EXTERNAL_REF_TOO_LONG"})
  void raisesTheCodedError(String code) throws IOException {
    LocalServer srv = server(new Reply(400, Map.of("success", false, "error", "x", "code", code)));
    ImzalaException err = assertThrows(ImzalaException.class, () -> client(srv).demands().updateExternalRef(DEMAND, REF));
    assertEquals(code, err.getCode());
    assertEquals(1, srv.calls.size());
  }

  @ParameterizedTest
  @ValueSource(strings = {"EXTERNAL_REF_INVALID", "EXTERNAL_REF_TOO_LONG"})
  void errorCodesAreCatalogued(String code) {
    assertTrue(ErrorCodes.isKnown(code));
    String text = ErrorCodes.describe(code);
    assertTrue(text.contains("Takip numarası"), text);
    assertFalse(text.contains("—"), text);
  }

  @Test
  void listSendsTheFilterOnlyWhenSet() throws IOException {
    Reply empty = ok(Map.of("demands", List.of(), "pagination", Map.of("page", 1, "limit", 20, "total", 0)));
    LocalServer srv = server(empty, empty);
    client(srv).demands().list(new ListDemandsParams().externalRef(REF));
    client(srv).demands().list();
    String first = URI.create(srv.calls.get(0).uri).getRawQuery();
    String second = URI.create(srv.calls.get(1).uri).getRawQuery();
    assertTrue(first != null && first.contains("external_ref=" + REF), first);
    assertTrue(second == null || !second.contains("external_ref="), second);
  }

  @Test
  void rateLimitedPatchIsNotRetried() throws IOException {
    LocalServer srv = server(
        new Reply(429, Map.of("success", false, "error", "Cok fazla istek", "code", "RATE_LIMIT_EXCEEDED"), Map.of("Retry-After", "0")),
        ok(Map.of()));
    assertThrows(ImzalaRateLimitException.class, () -> client(srv).demands().updateExternalRef(DEMAND, REF));
    assertEquals(1, srv.calls.size());
  }
}
