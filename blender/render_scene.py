"""
Jelenetek renderelése a weboldalhoz.

  Blender -b --factory-startup --python blender/render_scene.py -- <jelenet> <mit> [--res N] [--samples N]

  jelenet: reggel | este | paros
  mit:     test   – gyors, kis felbontású próba az üveggel
           still  – végleges kép az üveggel (helyettesítő kép, galéria)
           plate  – háttérkép az üveg nélkül, de az árnyékával és fényfoltjával
           env    – körpanoráma (EXR) az üveg helyéről, a böngészős 3D megvilágításához
           all    – still + plate + env
           close, macro-label, macro-cap, macro-base – közelik a galériába
           card   – kártyakép a termékcsempéhez: az üveg távolabbról, körülötte a jelenet
           studio – (reggel, este) az üveg egyedül, a páros kép műtermében és fényében
           napfeny – (reggel) az üveg a kőpulton, a falon az ablak fényfoltjával
           ejjeliszekreny – (este) az üveg az éjjeliszekrényen, mellette párna és takaró
           csomag – (paros) a két doboz és a két üveg, széles kép a csomagolás-szekcióhoz
"""
import json
import math
import os
import sys

import bpy

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)

from mono import render as R, scenes  # noqa: E402

ARGS = sys.argv[sys.argv.index("--") + 1:]
NAME, WHAT = ARGS[0], ARGS[1]


def opt(flag, default):
    return int(ARGS[ARGS.index(flag) + 1]) if flag in ARGS else default


RES = opt("--res", 2400)
SAMPLES = opt("--samples", 384)
OUT = os.path.join(HERE, "out", "scenes")
os.makedirs(OUT, exist_ok=True)


def bottle_objects(info):
    return [obj for parts in info["bottles"] for obj in parts.values()]


def build(scene):
    """A jelenet díszlete. A stúdió- és a csomagoláskép a páros műtermében készül."""
    if WHAT == "studio":
        return scenes.studio(scene, {"reggel": "classic", "este": "sleep"}[NAME])
    if WHAT == "csomag":
        return scenes.csomag(scene)
    return scenes.SCENES[NAME](scene)


def main():
    scene = R.reset_scene()
    info = build(scene)
    cam = scenes._camera(scene)
    objs = bottle_objects(info)

    if WHAT == "test":
        R.use_cycles(scene, samples=opt("--samples", 96))
        R.render(scene, os.path.join(OUT, f"{NAME}-test.png"), opt("--res", 900), opt("--res", 900))
        return

    shots = {
        # név: (kamera helye, célpont, gyújtótáv, rekesz, szélesség, magasság)
        "close": ((0.06, -0.40, 0.105), (0.0, 0.0, 0.058), 85, 5.6, 1500, 1950),
        "macro-label": ((0.05, -0.150, 0.040), (0.006, -0.0166, 0.0295), 100, 13.0, 1800, 1200),
        "macro-cap": ((0.055, -0.150, 0.118), (0.0, -0.004, 0.093), 100, 7.1, 1800, 1200),
        "macro-base": ((-0.05, -0.165, 0.03), (0.0, -0.008, 0.012), 100, 6.3, 1800, 1200),
        # Kártyakép (termékcsempe): az üveg távolabbról, körülötte a jelenet. Az üveg a kép
        # közepe fölött áll, mert a csempe alján szövegsáv van.
        "card": ((0.09, -0.68, 0.15), (0.0, 0.0, 0.036), 85, 8.0, 1800, 2000),
        "studio": ((0.09, -0.68, 0.15), (0.0, 0.0, 0.036), 85, 8.0, 1800, 2000),
    }
    # Jelenetenként eltérő, illetve csak egy jelenetben értelmezett felvételek
    scene_shots = {
        ("paros", "card"): ((0.045, -0.76, 0.15), (0.0, 0.0, 0.036), 85, 8.0, 1800, 2000),
        # Este balról nézünk: a lámpafény elölről éri a címkét, jobbra befér a párna széle
        ("este", "card"): ((-0.22, -0.62, 0.15), (0.025, 0.0, 0.036), 75, 8.0, 1800, 2000),
        ("reggel", "napfeny"): ((-0.15, -0.74, 0.19), (0.055, 0.10, 0.075), 58, 8.0, 1800, 2250),
        ("este", "ejjeliszekreny"): ((-0.20, -0.60, 0.17), (0.12, 0.06, 0.055), 58, 4.0, 1800, 2250),
        ("paros", "csomag"): ((0.0, -1.90, 0.21), (0.0, 0.0, 0.028), 85, 8.0, 2400, 1100),
    }
    # Ezeken a felvételeken az élesség az üveg elején (a címke síkján) van, nem a közepén
    label_focus = {"card", "studio", "napfeny", "ejjeliszekreny", "csomag"}
    if WHAT in shots or (NAME, WHAT) in scene_shots:
        # Közeli felvételek: az üveg részletei a jelenet fényében.
        location, target, lens, fstop, width, height = scene_shots.get((NAME, WHAT)) or shots[WHAT]
        focus = (scenes.Vector(target) - scenes.Vector(location)).length
        if len(info["bottles"]) == 2 and WHAT == "close":
            location = (0.03, -0.46, 0.105)
        if WHAT in label_focus:
            front = info["bottles"][0]["Label"].parent.location
            point = scenes.Vector((front.x, front.y - 0.0165, 0.045))
            focus = (point - scenes.Vector(location)).length
        cam_close = R.add_camera(scene, "Close", location, target, lens=lens, fstop=fstop, focus=focus)
        scene.camera = cam_close
        R.use_cycles(scene, samples=opt("--samples", 256))
        scale = opt("--res", width) / width
        R.render(scene, os.path.join(OUT, f"{NAME}-{WHAT}.png"), int(width * scale), int(height * scale))
        return

    if WHAT in ("still", "all"):
        R.use_cycles(scene, samples=SAMPLES)
        R.render(scene, os.path.join(OUT, f"{NAME}-still.png"), RES, RES)

    if WHAT in ("plate", "all"):
        R.use_cycles(scene, samples=SAMPLES)
        for obj in objs:
            obj.visible_camera = False
        R.render(scene, os.path.join(OUT, f"{NAME}-plate.png"), RES, RES)
        for obj in objs:
            obj.visible_camera = True

    if WHAT in ("env", "all"):
        R.use_cycles(scene, samples=min(SAMPLES, 256))
        for obj in objs:
            obj.hide_render = True
        # A lágy területfények (derítés, műtermi fények) a panorámán is látszanak,
        # így az üvegen tükröződnek. A nap és a lámpa pontfénye nem – azokat a
        # weboldal irányfényként adja hozzá (scene-config.ts `key`).
        for obj in scene.objects:
            if obj.type == "LIGHT" and obj.data.type == "AREA":
                obj.visible_camera = True
        data = bpy.data.cameras.new("EnvCamera")
        data.type = "PANO"
        data.panorama_type = "EQUIRECTANGULAR"
        data.clip_start = 0.01
        env_cam = bpy.data.objects.new("EnvCamera", data)
        env_cam.location = scenes.ENV_ORIGIN
        # Ezzel a forgatással a panoráma a világ tengelyeihez igazodik.
        env_cam.rotation_euler = (math.radians(90), 0, math.radians(-90))
        scene.collection.objects.link(env_cam)
        scene.camera = env_cam
        scene.view_settings.view_transform = "Standard"
        scene.view_settings.look = "None"
        scene.view_settings.exposure = 0.0
        # Tömörített (DWAA) EXR: töredéke a nyers HDR méretének, a three.js olvassa.
        R.output(scene, os.path.join(OUT, f"{NAME}-env.exr"), 1024, 512, fmt="OPEN_EXR")
        scene.render.image_settings.color_mode = "RGB"
        scene.render.image_settings.color_depth = "16"
        scene.render.image_settings.exr_codec = "DWAA"
        bpy.ops.render.render(write_still=True)
        print("RENDER KÉSZ:", scene.render.filepath)

    meta = {
        "camera": scenes.CAMERA,
        "envOrigin": scenes.ENV_ORIGIN,
        "pairOffset": scenes.PAIR_OFFSET,
        "exposure": {name: None for name in scenes.SCENES},
    }
    with open(os.path.join(OUT, "camera.json"), "w") as handle:
        json.dump(meta, handle, indent=2)


main()
