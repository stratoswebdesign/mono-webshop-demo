"""A mono papírdoboz: texturált karton, az előlapon a címke rendje, körben a dombornyomott vonal.

A textúrák a `blender/box_art.py`-val készülnek a címkerajzból (blender/textures/box-*.png).
Méretek (mm): 52 × 40 × 118, a 114 mm magas üveghez.
"""
import math
import os

import bmesh
import bpy

from .materials import TEX_DIR

MM = 0.001
BOX_W, BOX_D, BOX_H = 52.0, 40.0, 118.0        # egyezik a box_art.py-val
BOARD = 0.55                                    # kartonvastagság (mm)
PAPER_SRGB = {"classic": (0xEB, 0xE3, 0xD3), "sleep": (0x1F, 0x3B, 0x30)}


def _srgb(c):
    """sRGB (0..255) → lineáris RGBA."""
    def lin(v):
        v = v / 255.0
        return v / 12.92 if v <= 0.04045 else ((v + 0.055) / 1.055) ** 2.4
    return (lin(c[0]), lin(c[1]), lin(c[2]), 1.0)


def _paper(name):
    """Texturált karton alapja: matt, enyhe fényű papír rosttal és felhős egyenetlenséggel."""
    mat = bpy.data.materials.new(name)
    mat.use_nodes = True
    nodes, links = mat.node_tree.nodes, mat.node_tree.links
    nodes.clear()
    out = nodes.new("ShaderNodeOutputMaterial")
    bsdf = nodes.new("ShaderNodeBsdfPrincipled")
    links.new(bsdf.outputs[0], out.inputs["Surface"])
    bsdf.inputs["Roughness"].default_value = 0.9
    bsdf.inputs["Sheen Weight"].default_value = 0.12
    bsdf.inputs["Specular IOR Level"].default_value = 0.32
    coord = nodes.new("ShaderNodeTexCoord")
    fiber = nodes.new("ShaderNodeTexNoise")
    fiber.inputs["Scale"].default_value = 1500.0
    fiber.inputs["Detail"].default_value = 6.0
    fiber.inputs["Roughness"].default_value = 0.7
    links.new(coord.outputs["Object"], fiber.inputs["Vector"])
    fiber_bump = nodes.new("ShaderNodeBump")
    fiber_bump.inputs["Strength"].default_value = 0.22
    fiber_bump.inputs["Distance"].default_value = 0.00006
    links.new(fiber.outputs["Fac"], fiber_bump.inputs["Height"])
    cloud = nodes.new("ShaderNodeTexNoise")
    cloud.inputs["Scale"].default_value = 260.0
    cloud.inputs["Detail"].default_value = 3.0
    links.new(coord.outputs["Object"], cloud.inputs["Vector"])
    cloud_bump = nodes.new("ShaderNodeBump")
    cloud_bump.inputs["Strength"].default_value = 0.16
    cloud_bump.inputs["Distance"].default_value = 0.00012
    links.new(cloud.outputs["Fac"], cloud_bump.inputs["Height"])
    links.new(fiber_bump.outputs["Normal"], cloud_bump.inputs["Normal"])
    return mat, nodes, links, bsdf, coord, fiber, cloud_bump


def _tone(nodes, links, color, fiber):
    """A rost a színt is enyhén megmozgatja."""
    tone = nodes.new("ShaderNodeMapRange")
    tone.inputs["To Min"].default_value = 0.93
    tone.inputs["To Max"].default_value = 1.04
    links.new(fiber.outputs["Fac"], tone.inputs["Value"])
    mul = nodes.new("ShaderNodeMix")
    mul.data_type = "RGBA"
    mul.blend_type = "MULTIPLY"
    mul.inputs["Factor"].default_value = 1.0
    if isinstance(color, tuple):
        mul.inputs["A"].default_value = color
    else:
        links.new(color, mul.inputs["A"])
    links.new(tone.outputs["Result"], mul.inputs["B"])
    return mul.outputs["Result"]


def _image(nodes, name, non_color=False):
    tex = nodes.new("ShaderNodeTexImage")
    tex.image = bpy.data.images.load(os.path.join(TEX_DIR, name), check_existing=True)
    if non_color:
        tex.image.colorspace_settings.name = "Non-Color"
    tex.extension = "EXTEND"
    return tex


def wrap_material(variant):
    """A doboz négy oldala: nyomat + a körbefutó dombornyomott vonal."""
    mat, nodes, links, bsdf, coord, fiber, normal = _paper(f"BoxWrap_{variant}")
    tex = _image(nodes, f"box-{variant}-color.png")
    links.new(coord.outputs["UV"], tex.inputs["Vector"])
    links.new(_tone(nodes, links, tex.outputs["Color"], fiber), bsdf.inputs["Base Color"])
    height = _image(nodes, "box-height.png", non_color=True)
    height.interpolation = "Cubic"            # közelről se lépcsőzzön a domborítás
    links.new(coord.outputs["UV"], height.inputs["Vector"])
    emboss = nodes.new("ShaderNodeBump")
    emboss.inputs["Strength"].default_value = 1.0
    emboss.inputs["Distance"].default_value = 0.00042
    links.new(height.outputs["Color"], emboss.inputs["Height"])
    links.new(normal.outputs["Normal"], emboss.inputs["Normal"])
    links.new(emboss.outputs["Normal"], bsdf.inputs["Normal"])
    return mat


def plain_material(variant=None, color=None, name=None):
    """Nyomat nélküli karton: tető, fülek, alj."""
    mat, nodes, links, bsdf, coord, fiber, normal = _paper(name or f"BoxPaper_{variant}")
    links.new(_tone(nodes, links, color or _srgb(PAPER_SRGB[variant]), fiber), bsdf.inputs["Base Color"])
    links.new(normal.outputs["Normal"], bsdf.inputs["Normal"])
    return mat


def _empty(name, parent=None):
    obj = bpy.data.objects.new(name, None)
    bpy.context.scene.collection.objects.link(obj)
    if parent:
        obj.parent = parent
    return obj


def _panel(name, w, h, mat, inside, origin="bottom", bevel=0.0):
    """Kartonlap a helyi XY síkban: X szélesség, Y a hajtásél felől kifelé."""
    bm = bmesh.new()
    y0 = 0.0 if origin == "bottom" else -h / 2
    vs = [bm.verts.new((x * MM, y * MM, 0)) for x, y in ((-w / 2, y0), (w / 2, y0), (w / 2, y0 + h), (-w / 2, y0 + h))]
    bm.faces.new(vs)
    mesh = bpy.data.meshes.new(name)
    bm.to_mesh(mesh)
    bm.free()
    obj = bpy.data.objects.new(name, mesh)
    bpy.context.scene.collection.objects.link(obj)
    obj.data.materials.append(mat)
    obj.data.materials.append(inside)
    sol = obj.modifiers.new("Board", "SOLIDIFY")
    sol.thickness = BOARD * MM
    sol.offset = -1.0
    sol.material_offset = 1
    if bevel:
        bev = obj.modifiers.new("Edge", "BEVEL")
        bev.width = bevel * MM
        bev.segments = 2
        bev.limit_method = "ANGLE"
    return obj


def build_box(variant, name="Box"):
    """Zárt doboz. Az alap közepe az origó, az előlap -Y felé néz."""
    root = _empty(name)
    wrap = wrap_material(variant)
    plain = plain_material(variant)
    inside = plain_material(color=(0.66, 0.60, 0.50, 1.0), name="BoardInside")
    w, d, h = BOX_W, BOX_D, BOX_H
    per = 2 * (w + d)

    # Négy oldalfal egy darabban, a kiterített rajz UV-jával (elöl, jobb, hát, bal)
    bm = bmesh.new()
    uv = bm.loops.layers.uv.new("UVMap")
    corners = [(-w / 2, -d / 2), (w / 2, -d / 2), (w / 2, d / 2), (-w / 2, d / 2), (-w / 2, -d / 2)]
    us = [0.0, w / per, (w + d) / per, (2 * w + d) / per, 1.0]
    for i in range(4):
        (x0, y0), (x1, y1) = corners[i], corners[i + 1]
        vs = [bm.verts.new((x0 * MM, y0 * MM, 0)), bm.verts.new((x1 * MM, y1 * MM, 0)),
              bm.verts.new((x1 * MM, y1 * MM, h * MM)), bm.verts.new((x0 * MM, y0 * MM, h * MM))]
        face = bm.faces.new(vs)
        for loop, coord in zip(face.loops, [(us[i], 0), (us[i + 1], 0), (us[i + 1], 1), (us[i], 1)]):
            loop[uv].uv = coord
    bmesh.ops.remove_doubles(bm, verts=bm.verts, dist=1e-7)
    bmesh.ops.recalc_face_normals(bm, faces=bm.faces)
    mesh = bpy.data.meshes.new(f"{name}_Walls")
    bm.to_mesh(mesh)
    bm.free()
    walls = bpy.data.objects.new(f"{name}_Walls", mesh)
    bpy.context.scene.collection.objects.link(walls)
    walls.data.materials.append(wrap)
    walls.data.materials.append(inside)
    sol = walls.modifiers.new("Board", "SOLIDIFY")
    sol.thickness = BOARD * MM
    sol.offset = -1.0
    sol.material_offset = 1
    sol.material_offset_rim = 1
    bev = walls.modifiers.new("Edge", "BEVEL")
    bev.width = 0.35 * MM
    bev.segments = 3
    bev.limit_method = "ANGLE"
    bev.angle_limit = math.radians(40)
    walls.parent = root

    bottom = _panel(f"{name}_Bottom", w - 0.5, d - 0.5, plain, inside, origin="center")
    bottom.rotation_euler = (math.pi, 0, 0)
    bottom.location = (0, 0, 0.1 * MM)
    bottom.parent = root

    # Tető: a hátsó felső élen csuklik, elöl a betolófül lehajlik a doboz belsejébe
    lid = _empty(f"{name}_Lid", root)
    lid.location = (0, (d / 2 - BOARD) * MM, (h - 0.15) * MM)
    top = _panel(f"{name}_Top", w - 1.4, d - 0.9, plain, inside, bevel=0.2)
    top.parent = lid
    top.rotation_euler = (0, 0, math.pi)
    tuck_hinge = _empty(f"{name}_TuckHinge", lid)
    tuck_hinge.location = (0, -(d - 0.9) * MM, 0)
    tuck_hinge.rotation_euler = (math.radians(88.0), 0, 0)
    tuck = _panel(f"{name}_Tuck", w - 3.0, 13.0, plain, inside, bevel=0.2)
    tuck.parent = tuck_hinge
    tuck.rotation_euler = (0, 0, math.pi)
    return root
