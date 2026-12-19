# GeoJSON and DXF export against RFC 7946 and the DXF Reference (audit 12, 2026-12-19)

The question: do the exports in `js/lpn-geojson.js` (writer, importer) and `js/lpn-dxf.js` (writer; reader in `js/lpn-dxf-read.js`) say what the specifications require, and are the statements they make about themselves true?

## Reference

- **RFC 7946** (GeoJSON, 2016) read from the clauses: section 2 (UTF-8), 3.1.1 (position, longitude first), 3.1.2, 3.1.4, 3.1.6 (closed ring, right-hand rule), 3.1.9 (antimeridian), 3.2, 3.3, 4 (WGS 84, no `crs`), 11.2 (precision), 12 (media type, `.geojson`); RFC 8259 section 8.1.
- **Independent validators**, installed with npm into a folder outside the repo (`EC_GJ_REF`, default `/tmp/claude-1000/ref19/npm`; the harness says NOT RUN when absent): `@mapbox/geojsonhint` (RFC 7946 rules including the right-hand rule) and `@placemarkio/check-geojson`.
- **Autodesk DXF Reference** (AutoCAD 2000, AC1015) read from the grammar: group-code pairs, section order, TABLE group 70 counts, LWPOLYLINE 90/70/10/20, INSERT 66 + ATTRIB + SEQEND, symbol-table names, ATTDEF tags, `$INSUNITS` codes, string limits (2049; MTEXT chunks 250).
- **ezdxf 1.4.4** recover + audit, as a second, independent reader of what each file says (from `~/venvs/ezdxf`; the harness says NOT RUN when absent). Downloading a second copy of ezdxf was not done.
- UTM against a closed-form vector (central meridian: easting 500000 m; 45 N northing 4 982 950.4 m) and projected positions against proj4 run the other way and, for Web Mercator, the spherical formula.

Harness: `dev/lpn-spike/geojson-dxf-spec-harness.js` (117 checks; picked up by `run_harnesses.sh`, node only). Examples used: `Net3-Novato-CA-World` (latlon-originals, geographic), `Community-well-tank` (projected EPSG:2276), `Net1`, `Net1-SI` (local grid), plus hand-built documents.

## Compared

### GeoJSON, writer

- **3.3, 3.2, 3.1**: a FeatureCollection of Features, Point and LineString (Polygon for a closed Shape), `geometry` and `properties` present, properties an object, `id` only a string or number. No `crs` member anywhere. geojsonhint and check-geojson report nothing on Net3 (geographic), Community-well-tank (projected) and a file with Shapes.
- **3.1.1**: `[longitude, latitude]`; every Net3 node position equals the project's stored number with `===` (the user's characters ride through); no position beyond three elements.
- **3.1.4**: a pipe with bends is node, vertices, node, in order.
- **3.1.6**: a clockwise and a counterclockwise closed Shape both leave counterclockwise, with a closed ring of at least four positions; geojsonhint agrees.
- **4 and a projected project**: the page converts (it neither refuses nor writes the plane numbers). Community-well-tank (State Plane Texas North Central, US survey feet) lands at Munday, Texas, and projecting the output back gives the file's easting and northing to a millimetre. EPSG:3857 matches lon = x/R, lat = 2 atan(exp(y/R)) - 90 degrees to 1e-9. A local grid project is refused as `local`, nothing written, with a sentence saying why.
- **8259 / 2 / 12**: the file is UTF-8 with no byte order mark; the page writes it as `application/geo+json` with the extension `.geojson`. IDs with spaces, quotes, a backslash, a newline, CJK and an emoji survive a JSON round trip.
- **Round trip**: our own export is recognised by the importer; every node and link, ID, position and pipe bend comes back.

### DXF, writer (R2000, AC1015)

- Every line is a group code (integer) and a value, CRLF, ending in a line break; sections HEADER, CLASSES, TABLES, BLOCKS, ENTITIES, OBJECTS, then EOF; `$ACADVER`, `$HANDSEED` present.
- Each TABLE's group 70 equals its record count; every entity's layer is in the LAYER table; no symbol-table name holds `< > / \ " : ; ? * | = \``.
- LWPOLYLINE: group 90 equals the 10/20 pairs, a closed Shape sets 70 = 1 and does not write its first vertex twice, a pipe with bends has bends + 2 vertices.
- INSERT 66 matches the block's ATTDEFs; ATTRIBs follow, then SEQEND; tags equal the ATTDEF tags in order; no tag holds a space or `!`.
- No string exceeds 2049 characters (MTEXT chunks 250) and none holds a raw control character; a control character, caret, backslash, percent, non-Windows-1252 character and non-BMP character each come back through ezdxf as the writer documents.
- Numbers: 1e21, 1e-7 and a 17-digit coordinate come back from ezdxf as the same doubles; every coordinate is a decimal or `E` form.
- `$INSUNITS`: in 1, ft 2, mi 3, mm 4, cm 5, m 6, km 7, yd 10; `$MEASUREMENT` 0 for feet, 1 for metres.
- Coordinates: a grid project and a projected project are written number for number (the plane is stated in the read-me); a latitude/longitude project is written in UTM, and a node lands at its zone-10 WGS 84 position to a millimetre.
- ezdxf recover + audit: no errors and no fixes on Net1, Net1-SI, Community-well-tank and Net3 on the world, and on the identifier stress file.

## Found

1. **The GeoJSON said it had applied no datum shift when it had.** `lwn.coordinates` read "by proj4 with no datum shift, so a NAD83 system such as State Plane is treated as WGS 84". That is true for NAD83 (the definitions carry a zero shift), but proj4 applies the `+towgs84` a definition states, and 2,073 of the 5,240 definitions state a non-zero one. NAD27 State Plane (EPSG:32039) moves 108 m and OSGB 36 (EPSG:27700) 126 m from where the numbers would read as WGS 84. The positions are the better ones; the file's own description of them was false. **Fixed**: `EngCalcs.lpnCrsDatumShifted(code)` (`js/lpn-crs.js`) answers true, false, or null for an unknown code, and the writer states the shift when there is one. `dev/geojson.md` rewritten in place. The sentence is a member of the file, not a visitor string, so no language key is added.
2. **A long scenario name made a layer name over 255 characters.** `alternativeCode()` had no limit, so a 400-character scenario name wrote a 417-character layer name, which the DXF Reference and AutoCAD refuse. **Fixed**: the alternative is cut to 200 characters (code points, trailing underscores removed), leaving room for the `_2` that tells two long names apart. Names under 200 are unchanged.

## Differences left, and not defects

- **Antimeridian (RFC 7946 3.1.9).** A pipe between a node at 179.9 and one at -179.9 is written as the two-position LineString the RFC says SHOULD be cut, so a reader draws it across the globe. The writer is correct for every system within 300 km that does not straddle 180; nothing in the suite's mission scope reaches it. Not changed. Needs Tom's call only if a Pacific network is ever in scope.
- **Precision (RFC 7946 11.2).** A projected project's longitude and latitude are written with a double's 15 to 17 digits (`-99.631296909139`); the RFC recommends but does not require six decimals. They are numbers of ours, said so in `lwn.coordinates`; a geographic project's are the user's own characters. Not changed.
- **A projected project is converted, not refused.** RFC 7946 requires WGS 84; the page converts through proj4 and says so (now truthfully). This is the stated design (`dev/geojson.md`).
- **US survey feet are written as feet in `$INSUNITS`** (code 2). Code 21 is AutoCAD 2018 and later; the file follows R2000, and the read-me says which foot. The 2 ppm difference is stated, not hidden.
- **A custom property cannot overwrite `name` or `node_type`** in the page because every custom key carries the `custom_` prefix; a direct caller of `lpnExportGeoJson` that passes a bare key would overwrite the field. No such caller exists. Not changed.

## Not checked

- AutoCAD itself and the Autodesk TrueView opening of the DXF (ezdxf and the Reference grammar stand in); QGIS reading the GeoJSON.
- The DXF reader (`js/lpn-dxf-read.js`) beyond the existing round-trip harnesses (`dxf-import-roundtrip-harness.js`, `dxf-roundtrip-calc-harness.js`, browser-driven, not run here); the GeoJSON importer for files not from this suite (`lpnGeoJsonNetGuess`, mapped fields) and Shapes import.
- Field names and units against Gusnet and WNTR (a separate audit); result values; the scenario resolver.
- Multi-zone UTM drawings over 300 km; Norway and Svalbard UTM zone exceptions; the DXF of a network above 84 N.
- Antimeridian and polar networks in the GeoJSON beyond the difference noted above.
