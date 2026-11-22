"""API 1.18.0 tracking number (`external_ref`), checked on the wire against a
local HTTP server: PATCH path and body, the list filter, the create body, and
that the PATCH is never retried."""

from __future__ import annotations

from urllib.parse import parse_qs, urlparse

import pytest

from imzala import FileInput, Imzala
from imzala.error_codes import describe_error_code, is_known_error_code
from imzala.errors import ImzalaError, ImzalaRateLimitError
from imzala_client.api.demands_api import DemandsApi

from .helpers import patch_api
from .test_envelope import DEMAND, RATE_LIMITED, as_dict, client, json_body, ok, serve  # noqa: F401
from .test_resources import PARTY, PDF
from .test_resources import ok as sdk_ok

REF = "SIP-2026-00042"


class TestUpdateExternalRef:
    def test_patches_only_external_ref(self, serve):
        srv = serve(ok({"id": DEMAND, "external_ref": REF}))
        result = client(srv).demands.update_external_ref(DEMAND, REF)
        assert as_dict(result)["external_ref"] == REF
        assert srv.calls[0]["method"] == "PATCH"
        assert srv.calls[0]["path"] == f"/api/v1/demands/{DEMAND}/external-ref"
        assert json_body(srv.calls[0]) == {"external_ref": REF}

    def test_none_clears_the_value(self, serve):
        srv = serve(ok({"id": DEMAND, "external_ref": None}))
        client(srv).demands.update_external_ref(DEMAND, None)
        assert json_body(srv.calls[0]) == {"external_ref": None}

    @pytest.mark.parametrize("code", ["EXTERNAL_REF_INVALID", "EXTERNAL_REF_TOO_LONG"])
    def test_raises_the_coded_error(self, serve, code):
        srv = serve({"status": 400, "body": {"success": False, "error": "x", "code": code}})
        with pytest.raises(ImzalaError) as info:
            client(srv).demands.update_external_ref(DEMAND, REF)
        assert info.value.code == code
        assert len(srv.calls) == 1

    def test_not_found_without_access(self, serve):
        srv = serve({"status": 404, "body": {"success": False, "error": "x", "code": "DEMAND_NOT_FOUND"}})
        with pytest.raises(ImzalaError) as info:
            client(srv).demands.update_external_ref(DEMAND, REF)
        assert info.value.code == "DEMAND_NOT_FOUND"

    def test_rate_limited_write_is_not_retried(self, serve):
        srv = serve(RATE_LIMITED, ok({}))
        with pytest.raises(ImzalaRateLimitError):
            client(srv).demands.update_external_ref(DEMAND, REF)
        assert len(srv.calls) == 1


class TestListFilter:
    def test_sends_external_ref_query(self, serve):
        srv = serve(ok({"demands": [], "pagination": {"page": 1, "limit": 20, "total": 0}}))
        client(srv).demands.list(external_ref=REF)
        assert parse_qs(urlparse(srv.calls[0]["path"]).query)["external_ref"] == [REF]

    def test_leaves_it_out_when_not_set(self, serve):
        srv = serve(ok({"demands": [], "pagination": {"page": 1, "limit": 20, "total": 0}}))
        client(srv).demands.list()
        assert "external_ref" not in parse_qs(urlparse(srv.calls[0]["path"]).query)


class TestCreate:
    def test_create_sends_external_ref_in_the_body(self, serve):
        srv = serve(ok({"id": DEMAND, "external_ref": REF}, 201))
        client(srv).demands.create(
            {
                "template_id": DEMAND,
                "party_mapping": [
                    {"template_party_id": DEMAND, "first_name": "Ayşe", "last_name": "Yılmaz", "email": "ayse@example.com"}
                ],
                "external_ref": REF,
            }
        )
        assert json_body(srv.calls[0])["external_ref"] == REF

    def test_upload_document_forwards_external_ref(self):
        with patch_api(DemandsApi, "api_v1_demands_upload_post", return_value=sdk_ok({"id": "d2"})) as mocked:
            Imzala(api_key="imz_test").demands.upload_document(files=[PDF], parties=[PARTY], external_ref=REF)
        assert mocked.call_args.kwargs["external_ref"] == REF


@pytest.mark.parametrize("code", ["EXTERNAL_REF_INVALID", "EXTERNAL_REF_TOO_LONG"])
def test_error_codes_are_catalogued(code):
    assert is_known_error_code(code)
    assert "Takip numarası" in describe_error_code(code)
    assert "—" not in describe_error_code(code)
